<?php
header('Content-Type: application/json');
include 'koneksi.php';

if (isset($_GET['istilah_medis'])) {
    $kata = $_GET['istilah_medis'];

    // cari yang benar-benar cocok dulu
    $query = "SELECT * FROM terminologimedis WHERE LOWER(istilah_medis) = LOWER(?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $kata);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode(["success" => true, "data" => $data]);
    } else {
        // cari istilah yang mirip (pakai LIKE dan SOUNDEX)
        $suggest_query = "
            SELECT istilah_medis 
            FROM terminologimedis 
            WHERE istilah_medis LIKE CONCAT('%', ?, '%')
            OR SOUNDEX(istilah_medis) = SOUNDEX(?)
            LIMIT 1
        ";
        $suggest_stmt = $conn->prepare($suggest_query);
        $suggest_stmt->bind_param("ss", $kata, $kata);
        $suggest_stmt->execute();
        $suggest_result = $suggest_stmt->get_result();

        if ($suggest_result->num_rows > 0) {
            $suggestion = $suggest_result->fetch_assoc();
            echo json_encode([
                "success" => false,
                "message" => "Data tidak ditemukan.",
                "suggestion" => "Mungkin maksud Anda: " . $suggestion['istilah_medis']
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Data tidak ditemukan dan tidak ada saran yang mirip."]);
        }
    }
} else {
    echo json_encode(["success" => false, "message" => "Parameter istilah_medis belum dikirim."]);
}
?>
