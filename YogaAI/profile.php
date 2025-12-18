<?php
session_start();
require('acc/db.php'); 
require('includes/head.php');
require('includes/nav.php');

if(!isset($_GET['username'])){
    header('Location: index.php');
    exit;
}

$viewUsername = mysqli_real_escape_string($conn, $_GET['username']);
$sql = "SELECT * FROM user WHERE username = '$viewUsername'";
$res = mysqli_query($conn, $sql);

if(mysqli_num_rows($res) == 0){
    echo '<main><div class="container mt-5"><center><h2>User not found</h2><a href="index.php" class="mbtn">Go Home</a></center></div></main>';
    require('includes/footer.php');
    exit;
}

$row = mysqli_fetch_assoc($res);
$profile = $row['proflie'];
$uid = $row['user_id'];
$name = $row['name'];
$bio = $row['bio'];
$typeu = $row['type'];

if (isset($_GET['pageno'])) {
  $pageno = $_GET['pageno'];
} else {
  $pageno = 1;
}

$no_of_records_per_page = 9;
$offset = ($pageno-1) * $no_of_records_per_page; 

$total_pages_sql = "SELECT COUNT(*) FROM post where user_id = '$uid' ORDER BY `post_id` DESC";
$result = mysqli_query($conn,$total_pages_sql);
$total_rows = mysqli_fetch_array($result)[0];
$total_pages = ceil($total_rows / $no_of_records_per_page);

$sqlpost = "SELECT * FROM post where user_id = '$uid' ORDER BY `post_id` DESC LIMIT $offset, $no_of_records_per_page";
$resPost = mysqli_query($conn, $sqlpost);

// Count classes if teacher
$classCount = 0;
if($typeu == 'teacher'){
    $sqlClassCount = "SELECT COUNT(*) FROM class WHERE user_id = '$uid'";
    $resClassCount = mysqli_query($conn, $sqlClassCount);
    $classCount = mysqli_fetch_array($resClassCount)[0];
}
?>

<main>
<div class="container mt-4">
  <div class="row">
    <div class="col-md-3">
        <img class="userImg" src="<?php echo $profile ?>" alt="Profile" style="width: 200px; height: 200px; border-radius: 50%; object-fit: cover; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
    </div>
    <div class="col-md-9">
      <h3 style="margin-top: 44px;"><?php echo $name ?></h3>
      <h5>@<?php echo $viewUsername ?></h5>
      <span class="badge bg-<?php echo $typeu == 'teacher' ? 'success' : 'primary'; ?>"><?php echo ucfirst($typeu); ?></span>
      <h4 class="mt-3"><?php echo $bio ?></h4>
      
      <?php if($typeu == 'teacher'): ?>
      <p><i class="bi bi-book"></i> <?php echo $classCount; ?> Classes</p>
      <?php endif; ?>
      
      <div class="buttons mt-3">
        <a href="ai.php" class="mbtn_a" style="text-decoration: none;">USE AI</a>
        <?php if(isset($_SESSION['login'])): ?>
        <a href="social.php" class="mbtn_a" style="text-decoration: none;">SOCIAL</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <hr class="mt-4">
  
  <h4 class="mt-4"><i class="bi bi-grid-3x3-gap"></i> Posts by <?php echo $name; ?></h4>
  
  <div class="row mt-3">
    <?php 
    while ($rowP = mysqli_fetch_assoc($resPost)) {
        $post_id = $rowP['post_id'];
        $cap = $rowP['cap'];
        $type = $rowP['type']; 
        $url = $rowP['url']; 
        
        echo '<div class="col-sm-4 grid-margin mt-2">
            <div class="card">';
        
        if($type == 'text'){
            echo '<div class="card-body">
                <h4><b>'.$cap.'</b></h4>
                <div><a style="color: #000;text-decoration: none;" href="comments.php?post_id='.$post_id.'"><i class="bi bi-chat-quote-fill"></i> Comments</a></div>
            </div></div></div>'; 
        }
        else if($type == 'image'){
            echo '<div class="card-body">
                <h6><b>'.$cap.'</b></h6>
                <img style="height:200px; width:100%; object-fit: cover;" src="'.$url.'">
                <div class="mt-2"><a style="color: #000;text-decoration: none;" href="comments.php?post_id='.$post_id.'"><i class="bi bi-chat-quote-fill"></i> Comments</a></div>
            </div></div></div>'; 
        }
        else{
            echo '<div class="card-body">
                <h6><b>'.$cap.'</b></h6>
                <iframe id="yt" width="100%" height="200px" src="https://www.youtube.com/embed/'.$url.'"></iframe>
                <div class="mt-2"><a style="color: #000;text-decoration: none;" href="comments.php?post_id='.$post_id.'"><i class="bi bi-chat-quote-fill"></i> Comments</a></div>
            </div></div></div>'; 
        }
    }
    
    if($total_rows == 0){
        echo '<div class="col-12"><center><p>No posts yet</p></center></div>';
    }
    ?>
  </div>
  
  <?php if($total_rows > 0): ?>
  <div class="container-fluid">
    <ul class="pagination">
        <li><a class="btn btn-primary m-1" href="?username=<?php echo $viewUsername; ?>&pageno=1">First</a></li>
        <li class="btn btn-primary <?php if($pageno <= 1){ echo 'disabled'; } ?> m-1">
            <a style="color: #FFFFFF;text-decoration: none;" href="<?php if($pageno <= 1){ echo '#'; } else { echo "?username=$viewUsername&pageno=".($pageno - 1); } ?>">Prev</a>
        </li>
        <li class="btn btn-primary <?php if($pageno >= $total_pages){ echo 'disabled'; } ?> m-1">
            <a style="color: #FFFFFF;text-decoration: none;" href="<?php if($pageno >= $total_pages){ echo '#'; } else { echo "?username=$viewUsername&pageno=".($pageno + 1); } ?>">Next</a>
        </li>
        <li><a class="btn btn-primary m-1" href="?username=<?php echo $viewUsername; ?>&pageno=<?php echo $total_pages; ?>">Last</a></li>
    </ul>
  </div>
  <?php endif; ?>

</div>
</main>

<?php
require('includes/footer.php');
?>
