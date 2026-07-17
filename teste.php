<?php
include("db.php");

if ($conn) {
    echo "<div class='alert alert-success text-center'>✅ Conexão bem-sucedida com o banco!</div>";
    $result = $conn->query("SHOW TABLES");
    while ($row = $result->fetch_assoc()) {
        echo $row['Tables_in_recrutamento'] . "<br>";
    }
} else {
    echo "<div class='alert alert-danger text-center'>❌ Falha na conexão.</div>";
}
?>
 
