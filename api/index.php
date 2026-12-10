<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../fee_calculator.php";

function respond($data, $statusCode = 200)
{
    http_response_code($statusCode);
    echo json_encode($data);
    exit;
}

function getJsonInput()
{
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        respond(["error" => "Invalid JSON input"], 400);
    }

    return $data;
}

try {
    $method = $_SERVER["REQUEST_METHOD"];
    $path = rtrim(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH), "/");

    // 1. HEALTH CHECK
    if ($method === "GET" && $path === "/health") {
        respond(["status" => "ok"]);
    }

    // Identify supported endpoints
    $create = ($method === "POST" && $path === "/transfers");
    $get = ($method === "GET" && preg_match("#^/transfers/([0-9]+)$#", $path));
    $cancel = ($method === "PATCH" && preg_match("#^/transfers/([0-9]+)/cancel$#", $path));
    $customerTransfers = ($method === "GET" && preg_match("#^/customers/([0-9]+)/transfers$#", $path));

    if (!$create && !$get && !$cancel && !$customerTransfers) {
        respond(["error" => "Endpoint not found"], 404);
    }

    require_once __DIR__ . "/db.php";

    // 2. CREATE TRANSFER
    if ($create) {
        $data = getJsonInput();

        if (!isset($data["customer_id"], $data["recipient_id"], $data["amount"])) {
            respond(["error" => "customer_id, recipient_id and amount are required"], 400);
        }

        $customerId = filter_var($data["customer_id"], FILTER_VALIDATE_INT);
        $recipientId = filter_var($data["recipient_id"], FILTER_VALIDATE_INT);

        if ($customerId === false || $customerId <= 0 ||
            $recipientId === false || $recipientId <= 0) {
            respond(["error" => "Invalid customer or recipient ID"], 400);
        }

        if (!is_numeric($data["amount"]) || is_bool($data["amount"])) {
            respond(["error" => "Amount must be numeric"], 400);
        }

        $amount = round((float)$data["amount"], 2);

        if ($amount < 10 || $amount > 1000) {
            respond(["error" => "Amount must be between $10 and $1000"], 400);
        }

        // Confirm customer and recipient belong together
        $check = $pdo->prepare("
            SELECT r.id
            FROM recipients r
            WHERE r.id = :recipient_id
            AND r.customer_id = :customer_id
        ");

        $check->execute([
            ":recipient_id" => $recipientId,
            ":customer_id" => $customerId
        ]);

        if (!$check->fetch()) {
            respond(["error" => "Customer or recipient not found, or recipient does not belong to customer"], 404);
        }

        $fee = calculate_fee($amount);
        $total = round($amount + $fee, 2);

        $stmt = $pdo->prepare("
            INSERT INTO transfers
            (customer_id, recipient_id, amount, fee, total, status)
            VALUES
            (:customer_id, :recipient_id, :amount, :fee, :total, 'PENDING')
            RETURNING *
        ");

        $stmt->execute([
            ":customer_id" => $customerId,
            ":recipient_id" => $recipientId,
            ":amount" => $amount,
            ":fee" => $fee,
            ":total" => $total
        ]);

        respond([
            "message" => "Transfer created successfully",
            "transfer" => $stmt->fetch()
        ], 201);
    }

    // 3. GET TRANSFER BY ID
    if ($get) {
        preg_match("#^/transfers/([0-9]+)$#", $path, $matches);
        $id = (int)$matches[1];

        if ($id <= 0) {
            respond(["error" => "Invalid transfer ID"], 400);
        }

        $stmt = $pdo->prepare("SELECT * FROM transfers WHERE id = :id");
        $stmt->execute([":id" => $id]);

        $transfer = $stmt->fetch();

        if (!$transfer) {
            respond(["error" => "Transfer not found"], 404);
        }

        respond(["transfer" => $transfer]);
    }

    // 4. CANCEL TRANSFER
    if ($cancel) {
        preg_match("#^/transfers/([0-9]+)/cancel$#", $path, $matches);
        $id = (int)$matches[1];

        $stmt = $pdo->prepare("
            UPDATE transfers
            SET status = 'CANCELLED'
            WHERE id = :id
            AND status = 'PENDING'
            RETURNING *
        ");

        $stmt->execute([":id" => $id]);
        $transfer = $stmt->fetch();

        if (!$transfer) {
            $check = $pdo->prepare("SELECT status FROM transfers WHERE id = :id");
            $check->execute([":id" => $id]);
            $existing = $check->fetch();

            if (!$existing) {
                respond(["error" => "Transfer not found"], 404);
            }

            respond(["error" => "Only pending transfers can be cancelled"], 409);
        }

        respond([
            "message" => "Transfer cancelled successfully",
            "transfer" => $transfer
        ]);
    }

    // 5. GET CUSTOMER TRANSFERS WITH OPTIONAL STATUS FILTER
    if ($customerTransfers) {
        preg_match("#^/customers/([0-9]+)/transfers$#", $path, $matches);
        $customerId = (int)$matches[1];

        $sql = "SELECT * FROM transfers WHERE customer_id = :customer_id";
        $params = [":customer_id" => $customerId];

        if (isset($_GET["status"])) {
            $status = strtoupper(trim($_GET["status"]));

            $allowedStatuses = [
                "PENDING",
                "PAID",
                "FAILED",
                "CANCELLED"
            ];

            if (!in_array($status, $allowedStatuses, true)) {
                respond(["error" => "Invalid transfer status"], 400);
            }

            $sql .= " AND status = :status";
            $params[":status"] = $status;
        }

        $sql .= " ORDER BY created_at DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        respond(["transfers" => $stmt->fetchAll()]);
    }

} catch (Throwable $e) {
    error_log($e->getMessage());
    respond(["error" => "Internal server error"], 500);
}

?>