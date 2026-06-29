<?php
// ===== HEADER INCLUDE =====
include __DIR__ . "/../includes/header.php";

// ===== AUTOLOADER =====
spl_autoload_register(function($class_name){
    $file = __DIR__ . "/../classes/" . $class_name . ".php";
    if(file_exists($file)){
        include $file;
    } else {
        echo "<!-- Class file not found: " . $file . " -->";
    }
});

// ===== ID চেক করুন =====
if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "<div class='alert alert-danger'>Invalid ID!</div>";
    include __DIR__ . "/../includes/footer.php";
    exit;
}

$id = (int)$_GET['id']; // Integer কাস্ট করুন

// ===== ডাটাবেজ অবজেক্ট =====
$db = new database();

// ===== ডেটা ফেচ করুন =====
$sql = "SELECT * FROM milkproduction WHERE id = '$id'";
$databyid = $db->selectbyid($sql);

if(!$databyid){
    echo "<div class='alert alert-danger'>Data not found!</div>";
    include __DIR__ . "/../includes/footer.php";
    exit;
}

// ===== ফর্ম সাবমিট হ্যান্ডেল =====
if(isset($_POST['editmilkproduction'])){
    
    // ===== ডেটা স্যানিটাইজ করুন =====
    $cow_id = (int)$_POST['cow_id'];
    $tagno = htmlspecialchars(trim($_POST['tagno']));
    $farmer_name = htmlspecialchars(trim($_POST['farmer_name']));
    $date_of_visit = $_POST['date_of_visit'];
    $date_of_collection = $_POST['date_of_collection'];
    $morning_collection = (float)$_POST['morning_collection'];
    $afternoon_collection = (float)$_POST['afternoon_collection'];
    
    // ===== Total Collection ক্যালকুলেট করুন =====
    $total_collection = $morning_collection + $afternoon_collection;
    
    // ===== SQL Injection প্রতিরোধ =====
    $sql = "UPDATE milkproduction SET 
            cow_id = '$cow_id', 
            tagno = '$tagno', 
            farmer_name = '$farmer_name', 
            date_of_visit = '$date_of_visit', 
            date_of_collection = '$date_of_collection', 
            morning_collection = '$morning_collection', 
            afternoon_collection = '$afternoon_collection', 
            total_collection = '$total_collection'
            WHERE id = '$id'";
    
    // ===== আপডেট করুন =====
    $db->update($sql);
    
    // ===== আপডেটের পর ডেটা রিলোড করুন =====
    $sql = "SELECT * FROM milkproduction WHERE id = '$id'";
    $databyid = $db->selectbyid($sql);
    
    echo "<div class='alert alert-success'>Updated Successfully!</div>";
}
?>

<!-- ===== HTML ফর্ম ===== -->
<div class="container mt-3">
    <h5 class="card-title text-center mb-2 fw-light fs-5">Edit Milk Production Information</h5>
    
    <form method="POST" action="">
        <?php 
        // ===== কাউ ডেটা ফেচ করুন =====
        $sql_cowName = "SELECT id, tagno FROM cow ORDER BY id ASC"; 
        $alldata = $db->selectall($sql_cowName);
        ?>
        
        <div class="mb-3 mt-1">
            <label for="sel1" class="form-label">Cow Tag No. : </label>
            <select name="cow_id" class="form-select form-select-sm cowId" required>
                <option selected value="<?php echo $databyid->cow_id; ?>">
                    <?php echo $databyid->tagno; ?>
                </option>
                <?php foreach($alldata as $keys){ ?>
                    <option value="<?php echo $keys['id']; ?>">
                        <?php echo $keys['tagno']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        
        <div class="mb-1 mt-1">
            <input type="hidden" class="form-control" name="tagno" value="<?php echo $databyid->tagno; ?>">
        </div>
        
        <div class="mb-1 mt-1">
            <label class="form-label">Farmer Name:</label>
            <input type="text" class="form-control" name="farmer_name" 
                   value="<?php echo $databyid->farmer_name; ?>" readonly>
        </div>
        
        <div class="mb-1 mt-1">
            <label class="form-label">Date of Visit : </label>
            <strong><?php echo date('m-d-y', strtotime($databyid->date_of_visit)); ?></strong>
            <input type="date" class="form-control" name="date_of_visit" 
                   value="<?php echo $databyid->date_of_visit; ?>" required>
        </div>
        
        <div class="mb-1 mt-1">
            <label class="form-label">Date of Collection : </label>
            <strong><?php echo date('m-d-y', strtotime($databyid->date_of_collection)); ?></strong>
            <input type="date" class="form-control" name="date_of_collection" 
                   value="<?php echo $databyid->date_of_collection; ?>" required>
        </div>
        
        <div class="mb-1 mt-1">
            <label class="form-label">Morning Collection (Litre): </label>
            <input type="number" step="0.01" class="form-control" 
                   value="<?php echo $databyid->morning_collection; ?>" 
                   name="morning_collection" required>
        </div>
        
        <div class="mb-1 mt-1">
            <label class="form-label">Afternoon Collection (Litre) :</label>
            <input type="number" step="0.01" class="form-control" 
                   value="<?php echo $databyid->afternoon_collection; ?>" 
                   name="afternoon_collection" required>
        </div>
        
        <!-- ===== Total Collection (Auto Calculate - Readonly) ===== -->
        <div class="mb-1 mt-1">
            <label class="form-label">Total Collection (Litre) :</label>
            <input type="text" class="form-control" 
                   value="<?php echo $databyid->morning_collection + $databyid->afternoon_collection; ?>" 
                   readonly>
            <small class="text-muted">Auto-calculated from Morning + Afternoon</small>
        </div>
        
        <div class="mb-1 mt-3">
            <button type="submit" name="editmilkproduction" class="btn btn-primary">Update</button>
        </div>
    </form>
    
    <div class="mb-3 mt-3">
        <div class="small">
            <a href="milkproduction/allmilkproduction.php">Go to Milk Production List</a>
        </div>
    </div>
</div>

<?php 
include __DIR__ . "/../includes/footer.php"; 
?>