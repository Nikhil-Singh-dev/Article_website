<?php
// Include the main file (index.php)
include('aboutus.php');
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>Blogging Platform</title>

   <link rel="stylesheet" href="index.css">
</head>
<body>
    
    <!-- Header Section -->
    <header>
  

    <h1  class="hedding_nav"> Stories World</h1>
        <nav>
            <ul class="nav">
            
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#Articles">Articles</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>


        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <h2>Share Your Stories with the World</h2>
        <p>Join our community and start blogging today!</p>
        <button class="open-modal">Get Started</button>
    </section>
    

    <div class="overlay" id="overlay"></div>
    <div class="modal" id="model1">
        <div class="modal-header">
            <h2>Signup / Login</h2>
            <span class="close-btn" id="closeModel1"></span>
        </div>
        <form method="POST" action="">
    <input type="text" name="Name" placeholder="Name" required>
    <input type="email" name="email_Id" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Submit</button>
</form>
    </div>

    <script>
        // Modal Open/Close Logic
        const model1 = document.getElementById('model1');
        const overlay = document.getElementById('overlay');
        const openModalButton = document.querySelector('.open-modal');
        const closeModel1Button = document.getElementById('closeModel1');

        openModalButton.addEventListener('click', () => {
            model1.classList.add('active');
            overlay.classList.add('active');
            document.body.classList.add('no-scroll'); // Disable scrolling
        });

        closeModel1Button.addEventListener('click', () => {
            model1.classList.remove('active');
            overlay.classList.remove('active');
            document.body.classList.remove('no-scroll'); // Enable scrolling
        });

        overlay.addEventListener('click', () => {
            model1.classList.remove('active');
            overlay.classList.remove('active');
            document.body.classList.remove('no-scroll'); // Enable scrolling
        });
    </script>

    <!-- about us -->

    <section  id="about" >
        <h2>Our Mission</h2>
        <div class="features">
            <div class="feature">
                <h3>📢 Empower Expression</h3>
                <p>Create and share your unique thoughts.</p>
            </div>
            <div class="feature">
                <h3>🌍 Foster Community</h3>
                <p>Build connections and engage with others.</p>
            </div>
            <div class="feature">
                <h3>🚀 Simplify Blogging</h3>
                <p>Experience seamless content creation.</p>
            </div>
        </div>
    </section>

    <section>
        <h2>What We Offer</h2>
        <div class="features">
            <div class="feature">
                <h3>✍️ For Writers</h3>
                <p>Publish your articles, customize, and engage with readers.</p>
            </div>
            <div class="feature">
                <h3>📖 For Readers</h3>
                <p>Explore insightful content and interact via comments and likes.</p>
            </div>
            <div class="feature">
                <h3>🛠️ For Admins</h3>
                <p>Manage users and content while fostering community guidelines.</p>
            </div>
        </div>
    </section>

    <section>
        <h2>Meet the Team</h2>
        <div class="team">
            <div class="team-member">
                <img src="akhilesh.jpeg" alt="Jane Doe">
                <h3>Akhilesh patel</h3>
                <p>Product Designer</p>
            </div>
            <div class="team-member">
                <img src="rishabh.jpeg" alt="John Smith">
                <h3>Rishabh panday</h3>
                <p>Lead Developer</p>
            </div>
            <div class="team-member">
                <img src="ankit.jpeg" alt="Emily Johnson">
                <h3>Ankit Singh</h3>
                <p>Content Strategist</p>
            </div>
        </div>
    </section>

    <section>
        <h2>Why Join Us?</h2>
        <div class="why-join">
            <div class="reason">
                <h3>📜 Publish Seamlessly</h3>
                <p>Share your thoughts with the world.</p>
            </div>
            <div class="reason">
                <h3>💬 Engage Effortlessly</h3>
                <p>Connect through likes and comments.</p>
            </div>
            <div class="reason">
                <h3>📊 Analyze Your Growth</h3>
                <p>Gain insights into your audience and improve.</p>
            </div>
        </div>
    </section>

    
<!-- article -->
<section id="Articles">
    <h2>Recent Articles</h2>
    <div class="articles-container">
        <div class="article" data-id="1"> <!-- Unique data-id for each article -->
            <img src="article.jpeg" alt="Article Image 1">
            <h3>Article Title 1</h3>
            <p class="author-info"><strong>Author:</strong> Rosan thakur (ID: 1)</p>
            <p>
                Waqt bata sakta hai ki aapke paas kitni daulat hai,<br>
                lekin daulat kabhi nahi bata sakti ki aapke paas kitna waqt hai.<br>
                Isliye, man se ameer rahiye,<br>
                kyunki dhan toh aata jaata rehta hai, par ek sukoon bhara dil amar hota hai.<br>
                ~ Anjaane
            </p>
            <a href="#" class="read-more">Read More</a>
            <div class="actions">
                <div class="likes-dislikes">
                    <i class="fas fa-thumbs-up like-icon"></i>
                    <span class="like-count">0</span>
                    <i class="fas fa-thumbs-down dislike-icon"></i>
                    <span class="dislike-count">0</span>
                </div>
                <div class="comments">
                    <i class="fas fa-comments"></i>
                    <span class="comment-count">0</span> Comments
                </div>
            </div>
            <div class="comments-section">
                <input type="text" placeholder="Write a comment...">
                <button class="post-comment">Post Comment</button>
                <div class="comments-list"></div>
            </div>
        </div>
    </div>
</section>



        <script>
        document.querySelectorAll('.like-icon').forEach(likeButton => {
    likeButton.addEventListener('click', () => {
        const dislikeButton = likeButton.parentElement.querySelector('.dislike-icon');
        const likeCount = likeButton.nextElementSibling;
        likeButton.classList.toggle('liked');
        
        // Toggle like and update count
        if (likeButton.classList.contains('liked')) {
            likeCount.textContent = parseInt(likeCount.textContent) + 1;
            dislikeButton.classList.remove('disliked');
            dislikeButton.nextElementSibling.textContent = Math.max(
                0,
                parseInt(dislikeButton.nextElementSibling.textContent) - 1
            );
        } else {
            likeCount.textContent = parseInt(likeCount.textContent) - 1;
        }
    });
});


document.querySelectorAll('.dislike-icon').forEach(dislikeButton => {
    dislikeButton.addEventListener('click', () => {
        const likeButton = dislikeButton.parentElement.querySelector('.like-icon');
        const dislikeCount = dislikeButton.nextElementSibling;
        const likeCount = likeButton.nextElementSibling;

        // Toggle dislike
        dislikeButton.classList.toggle('disliked');

        if (dislikeButton.classList.contains('disliked')) {
            dislikeCount.textContent = parseInt(dislikeCount.textContent) + 1;

            // If like is active, deactivate it
            if (likeButton.classList.contains('liked')) {
                likeButton.classList.remove('liked');
                likeCount.textContent = Math.max(0, parseInt(likeCount.textContent) - 1);
            }
        } else {
            dislikeCount.textContent = Math.max(0, parseInt(dislikeCount.textContent) - 1);
        }
    });
});


document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.article').forEach(article => {
        const articleId = article.getAttribute('data-id');
        const commentList = article.querySelector('.comments-list');
        const commentCountElement = article.querySelector('.comment-count');
        const toggleComments = document.createElement('button');
        toggleComments.textContent = 'Show Comments';
        toggleComments.classList.add('toggle-comments');
        article.querySelector('.comments').appendChild(toggleComments);

        // Load saved comments from localStorage
        let savedComments = JSON.parse(localStorage.getItem(`comments-${articleId}`)) || [];
        savedComments.forEach(commentText => addCommentToDOM(commentList, commentText, commentCountElement, articleId));

        // Post comment functionality
        article.querySelector('.post-comment').addEventListener('click', (e) => {
            const inputField = e.target.previousElementSibling;
            const commentText = inputField.value.trim();

            if (commentText) {
                addCommentToDOM(commentList, commentText, commentCountElement, articleId);

                // Save comments to localStorage
                savedComments.push(commentText);
                localStorage.setItem(`comments-${articleId}`, JSON.stringify(savedComments));

                inputField.value = '';
            }
        });

        // Toggle Show/Hide Comments
        toggleComments.addEventListener('click', () => {
            if (commentList.style.display === 'none' || commentList.style.display === '') {
                commentList.style.display = 'block';
                toggleComments.textContent = 'Hide Comments';
            } else {
                commentList.style.display = 'none';
                toggleComments.textContent = 'Show Comments';
            }
        });
    });
});

// Function to add a comment to the DOM
function addCommentToDOM(commentList, commentText, commentCountElement, articleId) {
    const commentDiv = document.createElement('div');
    commentDiv.classList.add('comment');

    const commentPara = document.createElement('p');
    commentPara.textContent = commentText;
    commentDiv.appendChild(commentPara);

    const deleteButton = document.createElement('span');
    deleteButton.textContent = 'Delete';
    deleteButton.classList.add('delete-comment');
    commentDiv.appendChild(deleteButton);

    commentList.appendChild(commentDiv);

    // Update comment count
    commentCountElement.textContent = parseInt(commentCountElement.textContent) + 1;

    // Delete comment logic
    deleteButton.addEventListener('click', () => {
        commentList.removeChild(commentDiv);

        // Update comment count
        commentCountElement.textContent = Math.max(0, parseInt(commentCountElement.textContent) - 1);

        // Remove comment from localStorage
        let savedComments = JSON.parse(localStorage.getItem(`comments-${articleId}`)) || [];
        savedComments = savedComments.filter(comment => comment !== commentText);
        localStorage.setItem(`comments-${articleId}`, JSON.stringify(savedComments));
    });
}




document.querySelectorAll('.article').forEach(article => {
    const articleId = article.getAttribute('data-id'); // Unique ID for each article
    
    // Like and Dislike functionality
    const likeButton = article.querySelector('.like-icon');
    const dislikeButton = article.querySelector('.dislike-icon');
    const likeCount = article.querySelector('.like-count');
    const dislikeCount = article.querySelector('.dislike-count');
    
    // Initialize likes and dislikes from localStorage
    let savedLikes = JSON.parse(localStorage.getItem(`likes-${articleId}`)) || 0;
    let savedDislikes = JSON.parse(localStorage.getItem(`dislikes-${articleId}`)) || 0;
    
    likeCount.textContent = savedLikes;
    dislikeCount.textContent = savedDislikes;

    likeButton.addEventListener('click', () => {
        savedLikes++;
        localStorage.setItem(`likes-${articleId}`, JSON.stringify(savedLikes));
        likeCount.textContent = savedLikes;
    });

    dislikeButton.addEventListener('click', () => {
        savedDislikes++;
        localStorage.setItem(`dislikes-${articleId}`, JSON.stringify(savedDislikes));
        dislikeCount.textContent = savedDislikes;
    });
});


    </script>


    <!-- Contact Section -->
    


    <section id="contact" class="contact-section">
        <h2>Contact Us</h2>
        <form id="contactForm" action="index.php" method="POST">
    <input type="text" id="name" name="name" placeholder="Your Name" required>
    <input type="email" id="email" name="email" placeholder="Your Email" required>
    <textarea id="message" name="message" placeholder="Your Message" required></textarea>
    <button type="submit">Send Message</button>
</form>





        <div id="responseMessage" style="display: none; color: green;"></div> <!-- For response message -->
    </section>



  

    <!-- privaci policy -->


<!-- The Modal -->
<div id="privacyPolicyModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closeModal">&times;</span>
        <header>
    <h1>Privacy Policy</h1>
</header>

<div class="container">
    <h2>Introduction</h2>
    <p>Welcome to [Your Website Name]. We respect your privacy and are committed to protecting the personal information that you share with us. This Privacy Policy outlines how we collect, use, and safeguard your information when you visit our website.</p>

    <h2>Information We Collect</h2>
    <p>We collect various types of information to improve your experience on our website. This may include:</p>
    <ul>
        <li><strong>Personal Information:</strong> This includes any information that can identify you personally, such as your name, email address, and contact information.</li>
        <li><strong>Non-Personal Information:</strong> This includes data that does not identify you personally, such as your browser type, IP address, and usage data of our website.</li>
    </ul>

    <h2>How We Use Your Information</h2>
    <p>The information we collect may be used for the following purposes:</p>
    <ul>
        <li>To improve and personalize your experience on our website.</li>
        <li>To send periodic emails related to your inquiries or other products and services.</li>
        <li>To track website activity and improve website performance.</li>
    </ul>

    <h2>Data Protection</h2>
    <p>We take the security of your personal data seriously. We implement various security measures to ensure the protection of your personal information.</p>

    <h2>Sharing Your Information</h2>
    <p>We do not sell, trade, or rent your personal information to third parties. We may share your data with trusted third parties to help us operate our website or conduct business, provided these parties agree to keep your information confidential.</p>

    <h2>Cookies</h2>
    <p>We use cookies to enhance the user experience on our website. Cookies are small files placed on your device that help us track website usage and remember your preferences. You can choose to disable cookies through your browser settings, but this may affect your experience on our site.</p>

    <h2>Your Rights</h2>
    <p>You have the right to access, correct, or delete your personal information. If you wish to exercise any of these rights, please contact us at [Your Contact Email].</p>

    <h2>Changes to This Policy</h2>
    <p>We may update this Privacy Policy from time to time. Any changes will be reflected on this page with an updated "Last Updated" date. We encourage you to review this page periodically.</p>

    <h2>Contact Us</h2>
    <p>If you have any questions or concerns regarding this Privacy Policy, please contact us at:</p>
    <p><strong>Email:</strong> [Your Contact Email]</p>

</div>


  
    </div>
</div>



    <!-- Footer Section -->
    <footer>
        <p>&copy; 2025 Blogging Platform. All Rights Reserved.</p>
        <a href="#">Home</a> |
        <a class="showPolicyBtn" style="text-decoration: none;"> Privacy Policy</a>
        
        <script>
        // Get modal and button elements
        var modal = document.getElementById("privacyPolicyModal");
        var btns = document.querySelectorAll(".showPolicyBtn");;
        var span = document.getElementById("closeModal");

        // When the user clicks the button, open the modal
        btns.forEach(function(btn) {
    btn.onclick = function() {
        modal.style.display = "block"; // Har button ke click hone par modal open ho
    };
});

        //button ko click karte hi, close the modal
        span.onclick = function() {
            modal.style.display = "none";
        }

        //kahi bhi click karne per of the modal, close it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
    </footer>
    <?php
$servername = "localhost";
$username = "root"; // Default username
$password = ""; // Leave blank if no password
$database = "info_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST['Name'];
    $email = $_POST['email_Id'];
    $password = $_POST['password'];

    // Insert data into the database
    $sql = "INSERT INTO dable (name, email, password) VALUES (?, ?, ?)";

    // Use prepared statements for security
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $password); // Use 'sss' for all string fields

    if ($stmt->execute()) {
        echo "<script>alert('Record saved successfully!');</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>


<!-- for send email  -->
<script>
    document.getElementById("contactForm").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent the form from submitting the traditional way

    // Get form data
    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const message = document.getElementById("message").value;

    // Create FormData object to send data
    const formData = new FormData();
    formData.append("name", name);
    formData.append("email", email);
    formData.append("message", message);

    // Create AJAX request
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "aboutus.php", true); // Change this to aboutus.php

    xhr.onload = function() {
        if (xhr.status === 200) {
            // Show success message
            document.getElementById("responseMessage").style.display = "block";
            document.getElementById("responseMessage").innerHTML = "";
            document.getElementById("contactForm").reset(); // Reset form fields
        } else {
            // Show error message
            document.getElementById("responseMessage").style.display = "block";
            document.getElementById("responseMessage").innerHTML = "Something went wrong. Please try again.";
        }
    };

    xhr.send(formData); // Send form data to server
});
</script>





<!-- php miller lybrary ka use kar sakta hu  -->

<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


require 'frame/exception.php';
require 'frame/phpmailer.php';
require 'frame/smtp.php';


$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'tn8673436@gmail.com';
    $mail->Password   = 'vost rpsw fsgz ivoq'; 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    //Recipients
    $mail->setFrom('tn8673436@gmail.com', 'InkAnk');
    $mail->addAddress('akhilesh551938@gmail.com', 'Akhilesh');   
  
    

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'text contact form';
    $mail->Body    = 'This is the HTML message body <b>in bold!</b>';
   

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
</body>
</html>

<!-- vost rpsw fsgz ivoq  -->