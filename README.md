# Wiremit Transfer Service

A PHP REST API for managing customer money transfers.

## Technologies Used

- PHP 8.2
- PostgreSQL
- PDO
- Docker
- GitHub Actions

## Features

- Create money transfers.
- Calculate transfer fees at 3%, with a minimum fee of $2.
- Retrieve transfers by ID.
- Cancel pending transfers.
- Retrieve customer transfers.
- Filter transfers by status.
- Validate transfer information.

## Project Structure

text
wiremit-transfer-service/
│
├── api/
│   ├── db.php
│   └── index.php
│
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   └── queries.sql
│
├── tests/
│   └── api_test.php
│
├── fee_calculator.php
├── fee_calculator_test.php
├── Dockerfile
├── docker-compose.yml
├── .env.example
├── .gitignore
└── README.md