<?php
session_start();
if(!isset($_SESSION['login'])){
    header('Location: login.php');
}
require('acc/db.php'); 
require('includes/head.php');
require('includes/nav.php');

$username = $_SESSION['username'];
$sql = "SELECT * FROM user WHERE username = '$username'";
$res = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($res);
$uid = $row['user_id'];

if (isset($_GET['pageno'])) {
  $pageno = $_GET['pageno'];
} else {
  $pageno = 1;
}

$no_of_records_per_page = 12;
$offset = ($pageno-1) * $no_of_records_per_page; 

$total_pages_sql = "SELECT COUNT(*) FROM post ORDER BY post_id DESC";
$result = mysqli_query($conn,$total_pages_sql);
$total_rows = mysqli_fetch_array($result)[0];
$total_pages = ceil($total_rows / $no_of_records_per_page);

$sqlpost = "SELECT * FROM post ORDER BY post_id DESC LIMIT $offset, $no_of_records_per_page";
$resPost = mysqli_query($conn, $sqlpost);
?>

<main>
<div class="container mt-4">
    <center>
        <h2>🌟 Social Feed <span class="mtext">Community</span></h2>
        <p>Connect with other yoga enthusiasts and share your journey</p>
    </center>
    
    <div class="row mt-4">
        <?php 
        while ($rowP = mysqli_fetch_assoc($resPost)) {
            $post_id = $rowP['post_id'];
            $cap = $rowP['cap'];
            $type = $rowP['type']; 
            $url = $rowP['url'];
            $poster_id = $rowP['user_id'];
            
            // Get poster info
            $sqlUser = "SELECT * FROM user WHERE user_id = '$poster_id'";
            $resUser = mysqli_query($conn, $sqlUser);
            $rowUser = mysqli_fetch_assoc($resUser);
            $poster_name = $rowUser['name'];
            $poster_username = $rowUser['username'];
            $poster_profile = $rowUser['proflie'];
            
            echo '<div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center" style="background: #f8f9fa;">
                        <img src="'.$poster_profile.'" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px;">
                        <div>
                            <a href="profile.php?username='.$poster_username.'" style="color: #000; text-decoration: none; font-weight: bold;">'.$poster_name.'</a>
                            <br><small style="color: #666;">@'.$poster_username.'</small>
                        </div>
                    </div>';
            
            if($type == 'text'){
                echo '<div class="card-body">
                    <h5><b>'.$cap.'</b></h5>
                </div>';
            }
            else if($type == 'image'){
                echo '<img src="'.$url.'" style="width: 100%; height: 200px; object-fit: cover;">
                <div class="card-body">
                    <p><b>'.$cap.'</b></p>
                </div>';
            }
            else {
                echo '<div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/'.$url.'"></iframe>
                </div>
                <div class="card-body">
                    <p><b>'.$cap.'</b></p>
                </div>';
            }
            
            echo '<div class="card-footer">
                    <a style="color: #000; text-decoration: none;" href="comments.php?post_id='.$post_id.'">
                        <i class="bi bi-chat-quote-fill"></i> Comments
                    </a>
                </div>
            </div>
            </div>';
        }
        ?>
    </div>
    
    <div class="container-fluid">
        <ul class="pagination justify-content-center">
            <li><a class="btn btn-primary m-1" href="?pageno=1">First</a></li>
            <li class="btn btn-primary <?php if($pageno <= 1){ echo 'disabled'; } ?> m-1">
                <a style="color: #FFFFFF;text-decoration: none;" href="<?php if($pageno <= 1){ echo '#'; } else { echo "?pageno=".($pageno - 1); } ?>">Prev</a>
            </li>
            <li class="btn btn-primary <?php if($pageno >= $total_pages){ echo 'disabled'; } ?> m-1">
                <a style="color: #FFFFFF;text-decoration: none;" href="<?php if($pageno >= $total_pages){ echo '#'; } else { echo "?pageno=".($pageno + 1); } ?>">Next</a>
            </li>
            <li><a class="btn btn-primary m-1" href="?pageno=<?php echo $total_pages; ?>">Last</a></li>
        </ul>
    </div>
</div>
</main>

<?php
require('includes/footer.php');
?>
