<?php
// 1. Set the Content-Type header to JSON
header("Content-Type: application/json");

// 2. Database credentials
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "myapitesting";

// 3. Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// 4. Check connection
if (!$conn) {
    echo json_encode(["error" => "Connection hello failed: " . mysqli_connect_error()]);
    exit();
}

// 5. Accept only DELETE requests
if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {
    echo json_encode([
        "status"  => "error",
        "message" => "Only DELETE method is allowed"
    ]);
    mysqli_close($conn);
    exit();
}

// 6. Read and decode the incoming JSON body
$input = json_decode(file_get_contents("php://input"), true);

// 7. Validate required field
if (!isset($input["id"]) || $input["id"] === "") {
    echo json_encode([
        "status"  => "error",
        "message" => "Missing required field: id"
    ]);
    mysqli_close($conn);
    exit();
}

// 8. Sanitize input
$id = (int) $input["id"];

// 9. Check that the product exists before deleting
$check_sql = "SELECT id FROM products WHERE id = $id";
$check_result = mysqli_query($conn, $check_sql);

if (mysqli_num_rows($check_result) === 0) {
    echo json_encode([
        "status"  => "error",
        "message" => "Product with id $id not found"
    ]);
    mysqli_close($conn);
    exit();
}

// 10. SQL query to delete the product
$sql = "DELETE FROM products WHERE id = $id";
$result = mysqli_query($conn, $sql);

// 11. Check if delete was successful and respond
if ($result) {
    echo json_encode([
        "status"     => "success",
        "message"    => "Product deleted successfully",
        "product_id" => $id
    ], JSON_PRETTY_PRINT);
} else {
    echo json_encode([
        "status"  => "error",
        "message" => "Failed to delete product: " . mysqli_error($conn)
    ]);
}

// 12. Close connection
mysqli_close($conn);
?>
