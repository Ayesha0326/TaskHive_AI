    <?php
    session_start();
    include("../config/database.php");

    if(!isset($_SESSION['user_id']))
    {
        header("Location: ../login.php");
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $receiver_id = isset($_GET['user']) ? (int)$_GET['user'] : 0;

    if($receiver_id == 0)
    {
        die("Invalid User");
    }

    $user = mysqli_query($conn, "SELECT * FROM users WHERE id='$receiver_id'");
    $receiver = mysqli_fetch_assoc($user);

    if(!$receiver)
    {
        die("User Not Found");
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Chat with <?php echo htmlspecialchars($receiver['name']); ?></title>
      <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">>
        <link rel="stylesheet" href="../assets/css/chat.css?v=12.0">
    </head>
    <body>

   <div class="chat-wrapper">

    <!-- LEFT SIDEBAR -->
    <div class="chat-sidebar">

        <div class="sidebar-header">
            <h2>Conversations</h2>
        </div>

        <div class="search-box">
            <input type="text" placeholder="Search User">
        </div>

        <div class="user-list">

        <?php

        $list=mysqli_query($conn,"
        SELECT id,name,is_online
        FROM users
        WHERE id!='$user_id'
        ORDER BY name ASC
        ");

        while($row=mysqli_fetch_assoc($list))
        {

            $active=($row['id']==$receiver_id)?"active":"";

            $last=mysqli_query($conn,"
            SELECT message
            FROM messages
            WHERE
            (sender_id='$user_id' AND receiver_id='".$row['id']."')
            OR
            (sender_id='".$row['id']."' AND receiver_id='$user_id')
            ORDER BY id DESC
            LIMIT 1
            ");

            $lastMessage=mysqli_fetch_assoc($last);
        ?>

        <a href="chat-box.php?user=<?php echo $row['id'];?>"
        class="user-item <?php echo $active;?>">

            <div class="avatar">
                <?php echo strtoupper(substr($row['name'],0,1)); ?>
            </div>

            <div class="user-info">

                <h3>
                    <?php echo htmlspecialchars($row['name']); ?>
                </h3>

                <p>
                <?php
                echo !empty($lastMessage['message'])
                ? htmlspecialchars(substr($lastMessage['message'],0,30))
                : "Start Conversation";
                ?>
                </p>

            </div>

            <span class="<?php echo $row['is_online'] ? 'online' : 'offline'; ?>"></span>

        </a>

        <?php } ?>

        </div>

    </div>

    <!-- RIGHT CHAT AREA -->
    <div class="chat-area">

        <!-- RIGHT SIDE ACTIVE CHAT WINDOW -->
        <div class="chat-area">
            <div class="chat-top">
                <div class="chat-user">
                    <div class="avatar">
                        <?php echo strtoupper(substr($receiver['name'],0,1)); ?>
                    </div>
                    <div>
                        <h2><?php echo htmlspecialchars($receiver['name']); ?></h2>
                        <p class="last-seen">
                            <?php echo (isset($receiver['is_online']) && $receiver['is_online']==1) ? "🟢 Online" : "⚫ Offline"; ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- MESSAGES FEED SCROLLER -->
            <div class="messages" id="messages">
                <!-- AJAX messages ko yahan dynamically load karega -->
            </div>

            <!-- INPUT ACTION FORM BAR -->
            <div class="chat-bottom">
                <form id="chatForm" class="chat-form" method="POST" action="">
                    <input type="hidden" name="receiver_id" id="receiver_id" value="<?php echo $receiver_id; ?>">
                    <input type="text" name="message" id="message" placeholder="Type your message..." required autocomplete="off">
                    <button type="submit" id="sendBtn">
                        <i class="fa-solid fa-paper-plane"></i> Send
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- REAL-TIME AJAX JAVASCRIPT WORKER -->
    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const chatForm = document.querySelector("#chatForm");
        const inputField = document.querySelector("#message");
        const chatBox = document.querySelector("#messages");
        const receiverId = document.querySelector("#receiver_id").value;
        
        let shouldScroll = true;

        // Chat box ko niche scroll karne ka function
        function scrollToBottom() {
            if(chatBox) {
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        }

        // 1. MESSAGES READ/FETCH ENGINE (Bina page refresh kiye messages screen par layega)
        setInterval(() => {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "get-chat.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.onload = () => {
                if(xhr.status === 200) {
                    let data = xhr.responseText.trim();
                    
                    // Sirf tabhi HTML update karein jab koi naya message aaya ho (taake screen flicker na ho)
                    if(chatBox.innerHTML !== data) {
                        chatBox.innerHTML = data;
                        if(shouldScroll) {
                            scrollToBottom();
                        }
                    }
                }
            };
            xhr.send("receiver_id=" + receiverId);
        }, 1000); // Har 1 second baad chat khud refresh hogi!

        // User agar khud upar scroll kare toh auto-scroll temporary band ho jaye
        if(chatBox) {
            chatBox.addEventListener("scroll", () => {
                let diff = chatBox.scrollHeight - chatBox.scrollTop;
                shouldScroll = diff <= chatBox.clientHeight + 100;
            });
        }

        // 2. MESSAGE INSERT/SEND ENGINE (Bina page refresh kiye data table me bhejega)
        if(chatForm) {
            chatForm.onsubmit = (e) => {
                e.preventDefault(); // Form refresh ko permanent block kiya

                let msg = inputField.value.trim();
                if(msg === "") return;

                let xhr = new XMLHttpRequest();
                xhr.open("POST", "insert-chat.php", true);
                xhr.onload = () => {
                    if(xhr.status === 200) {
                        let data = xhr.responseText.trim();
                        if(data === "success") {
                            inputField.value = ""; // Textbox khali karein
                            shouldScroll = true;
                            scrollToBottom(); // Screen ko instant niche le jayein
                        } else {
                            alert("Error: " + data);
                        }
                    }
                };

                let formData = new FormData(chatForm);
                xhr.send(formData);
            };
        }
    });
    </script>
<script>

setInterval(function(){

fetch("../includes/update-status.php");

},5000);

</script>
    </body>
    </html>
