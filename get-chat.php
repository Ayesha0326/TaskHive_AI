    <?php
    session_start();
    include("../config/database.php");

    if(isset($_SESSION['user_id']) && isset($_POST['receiver_id'])) {
        $user_id = $_SESSION['user_id'];
        $receiver_id = mysqli_real_escape_string($conn, $_POST['receiver_id']);
        
        $output = "";
        
        // Two-way messaging fetch filter query
        $query = "SELECT * FROM messages 
                WHERE (sender_id='$user_id' AND receiver_id='$receiver_id') 
                OR (sender_id='$receiver_id' AND receiver_id='$user_id') 
                ORDER BY id ASC";
                
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) > 0) {
            while($msg = mysqli_fetch_assoc($result)) {
                // Me ya other class dynamic allocation
                $class = ($msg['sender_id'] == $user_id) ? "me" : "other";
                $time = date("h:i A", strtotime($msg['created_at']));
                
                $output .= '<div class="message ' . $class . '">
                                <p>' . nl2br(htmlspecialchars($msg['message'])) . '</p>
                                <span class="time">' . $time . '</span>';
                
                if($class == 'me') {
                    $seen_text = (isset($msg['is_seen']) && $msg['is_seen'] == 1) ? "✓✓ Seen" : "✓ Sent";
                    $output .= '<div class="seen">' . $seen_text . '</div>';
                }
                
                $output .= '</div>';
            }
            echo $output;
        } else {
            echo '<div class="no-msg" style="text-align:center;color:#85a396;padding-top:30px;">No conversation yet. Say hello!</div>';
        }
    }
    ?>
