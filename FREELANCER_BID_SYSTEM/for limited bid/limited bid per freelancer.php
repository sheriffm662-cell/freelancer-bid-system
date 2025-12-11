if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bid_amount = $_POST['bid_amount'];
    $days       = $_POST['days'];

    // check if this freelancer already bid on this project
    $check = $conn->query("SELECT id FROM bids
                           WHERE project_id = $project_id
                             AND freelancer_id = $freelancer_id");
    if ($check->num_rows > 0) {
        $message = "You have already placed a bid on this project.";
    } else {
        $sql = "INSERT INTO bids (project_id, freelancer_id, bid_amount, days_to_complete)
                VALUES ($project_id, $freelancer_id, $bid_amount, $days)";
        if ($conn->query($sql) === TRUE) {
            $message = "Bid placed successfully.";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
