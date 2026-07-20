<?php

$data = [
    "openapi" => "3.0.0",
    "info" => [
        "title" => "E-Procurement API",
        "version" => "1.0.0",
        "description" => "API Documentation for E-Procurement (Tender & Bidding System)"
    ],
    "servers" => [
        ["url" => "http://localhost:8000/api", "description" => "Local Server"]
    ],
    "components" => [
        "securitySchemes" => [
            "bearerAuth" => [
                "type" => "http",
                "scheme" => "bearer",
                "bearerFormat" => "JWT"
            ]
        ]
    ],
    "security" => [
        ["bearerAuth" => []]
    ],
    "paths" => [
        "/register" => [
            "post" => [
                "tags" => ["Auth"],
                "summary" => "Register a new vendor/admin",
                "security" => [],
                "requestBody" => [
                    "required" => true,
                    "content" => [
                        "application/json" => [
                            "schema" => [
                                "type" => "object",
                                "properties" => [
                                    "name" => ["type" => "string"],
                                    "email" => ["type" => "string"],
                                    "password" => ["type" => "string"],
                                    "password_confirmation" => ["type" => "string"],
                                    "role" => ["type" => "string", "enum" => ["vendor", "admin"]],
                                    "address" => ["type" => "string"],
                                    "contact" => ["type" => "string"]
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => ["201" => ["description" => "Created"]]
            ]
        ],
        "/login" => [
            "post" => [
                "tags" => ["Auth"],
                "summary" => "Login",
                "security" => [],
                "requestBody" => [
                    "required" => true,
                    "content" => [
                        "application/json" => [
                            "schema" => [
                                "type" => "object",
                                "properties" => [
                                    "email" => ["type" => "string"],
                                    "password" => ["type" => "string"]
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/forgot-password" => [
            "post" => [
                "tags" => ["Auth"],
                "summary" => "Forgot Password (Direct Reset)",
                "security" => [],
                "requestBody" => [
                    "required" => true,
                    "content" => [
                        "application/json" => [
                            "schema" => [
                                "type" => "object",
                                "properties" => [
                                    "email" => ["type" => "string"],
                                    "password" => ["type" => "string"],
                                    "password_confirmation" => ["type" => "string"]
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/logout" => [
            "post" => [
                "tags" => ["Auth"],
                "summary" => "Logout",
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/user" => [
            "get" => [
                "tags" => ["Auth"],
                "summary" => "Get current user profile",
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/user/update-password" => [
            "post" => [
                "tags" => ["Auth"],
                "summary" => "Update Password",
                "requestBody" => [
                    "required" => true,
                    "content" => [
                        "application/json" => [
                            "schema" => [
                                "type" => "object",
                                "properties" => [
                                    "password" => ["type" => "string"],
                                    "password_confirmation" => ["type" => "string"]
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/vendor/documents" => [
            "post" => [
                "tags" => ["Vendor"],
                "summary" => "Upload Vendor Document",
                "requestBody" => [
                    "required" => true,
                    "content" => [
                        "multipart/form-data" => [
                            "schema" => [
                                "type" => "object",
                                "properties" => [
                                    "document_type" => ["type" => "string"],
                                    "file" => ["type" => "string", "format" => "binary"]
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => ["201" => ["description" => "Success"]]
            ],
            "get" => [
                "tags" => ["Vendor"],
                "summary" => "Get My Documents",
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/notifications" => [
            "get" => [
                "tags" => ["Notifications"],
                "summary" => "Get Notifications",
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/notifications/token" => [
            "post" => [
                "tags" => ["Notifications"],
                "summary" => "Update FCM Token",
                "requestBody" => [
                    "required" => true,
                    "content" => [
                        "application/json" => [
                            "schema" => [
                                "type" => "object",
                                "properties" => [
                                    "fcm_token" => ["type" => "string"]
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/notifications/{id}/read" => [
            "post" => [
                "tags" => ["Notifications"],
                "summary" => "Mark Notification as Read",
                "parameters" => [
                    ["name" => "id", "in" => "path", "required" => true, "schema" => ["type" => "integer"]]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/admin/vendors" => [
            "get" => [
                "tags" => ["Admin - Vendors"],
                "summary" => "List all vendors",
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/admin/vendors/{id}/verify" => [
            "post" => [
                "tags" => ["Admin - Vendors"],
                "summary" => "Verify Vendor",
                "parameters" => [
                    ["name" => "id", "in" => "path", "required" => true, "schema" => ["type" => "integer"]]
                ],
                "requestBody" => [
                    "required" => true,
                    "content" => [
                        "application/json" => [
                            "schema" => [
                                "type" => "object",
                                "properties" => [
                                    "status" => ["type" => "string", "enum" => ["approved", "rejected", "pending"]]
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/tenders" => [
            "get" => [
                "tags" => ["Tenders"],
                "summary" => "List Tenders",
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/tenders/{id}" => [
            "get" => [
                "tags" => ["Tenders"],
                "summary" => "View Tender Details",
                "parameters" => [
                    ["name" => "id", "in" => "path", "required" => true, "schema" => ["type" => "integer"]]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/tenders/{id}/join" => [
            "post" => [
                "tags" => ["Tenders"],
                "summary" => "Join Tender",
                "parameters" => [
                    ["name" => "id", "in" => "path", "required" => true, "schema" => ["type" => "integer"]]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/tenders/{id}/aanwijzing" => [
            "get" => [
                "tags" => ["Tenders"],
                "summary" => "Get Aanwijzings",
                "parameters" => [
                    ["name" => "id", "in" => "path", "required" => true, "schema" => ["type" => "integer"]]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/admin/tenders" => [
            "post" => [
                "tags" => ["Admin - Tenders"],
                "summary" => "Create Tender",
                "requestBody" => [
                    "required" => true,
                    "content" => [
                        "application/json" => [
                            "schema" => [
                                "type" => "object",
                                "properties" => [
                                    "title" => ["type" => "string"],
                                    "description" => ["type" => "string"],
                                    "start_date" => ["type" => "string", "format" => "date"],
                                    "end_date" => ["type" => "string", "format" => "date"],
                                    "bidding_start_time" => ["type" => "string"],
                                    "bidding_end_time" => ["type" => "string"],
                                    "budget" => ["type" => "number"]
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => ["201" => ["description" => "Success"]]
            ]
        ],
        "/admin/tenders/{id}/status" => [
            "patch" => [
                "tags" => ["Admin - Tenders"],
                "summary" => "Update Tender Status",
                "parameters" => [
                    ["name" => "id", "in" => "path", "required" => true, "schema" => ["type" => "integer"]]
                ],
                "requestBody" => [
                    "required" => true,
                    "content" => [
                        "application/json" => [
                            "schema" => [
                                "type" => "object",
                                "properties" => [
                                    "status" => ["type" => "string", "enum" => ["draft", "open", "aanwijzing", "bidding", "closed", "finished"]]
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/admin/tenders/{id}/aanwijzing" => [
            "post" => [
                "tags" => ["Admin - Tenders"],
                "summary" => "Create Aanwijzing",
                "parameters" => [
                    ["name" => "id", "in" => "path", "required" => true, "schema" => ["type" => "integer"]]
                ],
                "requestBody" => [
                    "required" => true,
                    "content" => [
                        "multipart/form-data" => [
                            "schema" => [
                                "type" => "object",
                                "properties" => [
                                    "title" => ["type" => "string"],
                                    "description" => ["type" => "string"],
                                    "file" => ["type" => "string", "format" => "binary"]
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/tenders/{id}/bids" => [
            "post" => [
                "tags" => ["Bidding"],
                "summary" => "Submit a Bid",
                "parameters" => [
                    ["name" => "id", "in" => "path", "required" => true, "schema" => ["type" => "integer"]]
                ],
                "requestBody" => [
                    "required" => true,
                    "content" => [
                        "application/json" => [
                            "schema" => [
                                "type" => "object",
                                "properties" => [
                                    "bid_amount" => ["type" => "number"],
                                    "description" => ["type" => "string"]
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/admin/tenders/{id}/bids" => [
            "get" => [
                "tags" => ["Bidding"],
                "summary" => "Get Bids",
                "parameters" => [
                    ["name" => "id", "in" => "path", "required" => true, "schema" => ["type" => "integer"]]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/admin/tenders/{id}/winner" => [
            "post" => [
                "tags" => ["Winner"],
                "summary" => "Select Winner",
                "parameters" => [
                    ["name" => "id", "in" => "path", "required" => true, "schema" => ["type" => "integer"]]
                ],
                "requestBody" => [
                    "required" => true,
                    "content" => [
                        "application/json" => [
                            "schema" => [
                                "type" => "object",
                                "properties" => [
                                    "bidding_id" => ["type" => "integer"]
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/tenders/{id}/result" => [
            "get" => [
                "tags" => ["Winner"],
                "summary" => "Get Winner Result",
                "parameters" => [
                    ["name" => "id", "in" => "path", "required" => true, "schema" => ["type" => "integer"]]
                ],
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ],
        "/admin/dashboard" => [
            "get" => [
                "tags" => ["Admin - Dashboard"],
                "summary" => "Get Dashboard Stats",
                "responses" => ["200" => ["description" => "Success"]]
            ]
        ]
    ]
];

file_put_contents(__DIR__ . '/apidog_documentation.json', json_encode($data, JSON_PRETTY_PRINT));
echo "JSON Documentation Generated Successfully!";
