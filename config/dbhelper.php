<?php
require_once('config.php');

function execute($sql) {
    // Create connection
    $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
    mysqli_set_charset($conn, 'utf8');

    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Execute query
    $result = mysqli_query($conn, $sql);

    // Close connection
    mysqli_close($conn);

    return $result;
}

function executeResult($sql) {
    // Create connection
    $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
    mysqli_set_charset($conn, 'utf8');

    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Execute query
    $result = mysqli_query($conn, $sql);
    $data = [];

    if ($result != null) {
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            $data[] = $row;
        }
    }

    // Close connection
    mysqli_close($conn);

    return $data;
}

function executeSingleResult($sql) {
    // Create connection
    $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
    mysqli_set_charset($conn, 'utf8');

    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Execute query
    $result = mysqli_query($conn, $sql);
    $row = null;

    if ($result != null) {
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    }

    // Close connection
    mysqli_close($conn);

    return $row;
}
?> 