<?php
header('Content-Type: text/html');

$result = null;
if (isset($_POST['angka1']) && isset($_POST['angka2']) && isset($_POST['operator'])) {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $operator = $_POST['operator'];

    if (is_numeric($angka1) && is_numeric($angka2)) {
        switch ($operator) {
            case '+':
                $result = $angka1 + $angka2;
                break;
            case '-':
                $result = $angka1 - $angka2;
                break;
            case '*':
                $result = $angka1 * $angka2;
                break;
            case '/':
                if ($angka2 != 0) {
                    $result = $angka1 / $angka2;
                } else {
                    $result = "Tidak bisa dibagi dengan nol!";
                }
                break;
            default:
                $result = "Operator tidak valid.";
                break;
        }
    } else {
        $result = "Input harus berupa angka.";
    }
} else {
    $result = "Masukkan angka dan operator.";
}

echo "Hasil: " . htmlspecialchars($result);
?>