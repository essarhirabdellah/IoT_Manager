<?php
 session_start();
 include('./conctions.php');
 include('./qouries.php');
// session_start();
// var_dump($_GET['id']);
$result_row = mysqli_query($con,Qoury_row_id_dives($_GET['id']));
//var_dump($result_row);
$dv_row = mysqli_fetch_all($result_row);
//var_dump($dv_row);
// if (isset($_SESSION['alertupdate']) ) {
    
//    echo $_SESSION['alertupdate'] ;
//    unset($_SESSION['alertupdate'] );
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Equipment</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <style>
        body { background: #f4f7fc; font-family: 'Segoe UI', system-ui, sans-serif; }
        .card { border: none; border-radius: 16px; box-shadow: 0 6px 18px rgba(0,0,0,0.04); }
        .form-label { font-weight: 600; font-size: .9rem; color: #2c3e50; }
        .required-star { color: #dc3545; }
    </style>
</head>
<body>

<div class="container py-5" style="max-width: 640px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-semibold text-secondary mb-0">
            <i class="bi bi-pencil-square me-2"></i>Edit equipment
        </h1>
        <a href="index.html" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to list
        </a>
    </div>

    <div class="card p-4">
        <form id="deviceForm" method="post" action="/save_update.php" novalidate>

            <!-- Name -->
             <input type="hidden" name="id" value="<?= $dv_row[0][0]?>">
            <div class="mb-3">
                <label for="name" class="form-label">
                    Name <span class="required-star">*</span>
                </label>
                <input type="text" class="form-control" id="name" name="name"
                       maxlength="150" value="<?=$dv_row[0][1]?>" required>
                <div class="invalid-feedback" id="nameError"></div>
            </div>

            <!-- Serial number -->
            <div class="mb-3">
                <label for="serial_number" class="form-label">
                    Serial number <span class="required-star">*</span>
                </label>
                <input type="text" class="form-control" id="serial_number" name="serial_number"
                       maxlength="100" value="<?=$dv_row[0][2]?>" required>
                <div class="invalid-feedback" id="serialError"></div>
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label for="status" class="form-label">
                    Status <span class="required-star">*</span>
                </label>
                <select class="form-select" id="status" name="status" required>
                    <option value="" disabled>— Select a status —</option>
                    <option value="Online" selected>Online</option>
                    <option value="Offline">Offline</option>
                    <option value="Under maintenance">Under maintenance</option>
                </select>
                <div class="invalid-feedback" id="statusError"></div>
            </div>

            <!-- Location -->
            <div class="mb-3">
                <label for="location_id" class="form-label">
                    Location <span class="required-star">*</span>
                </label>
                <select class="form-select" id="location_id" name="location_id" required>
                    <option value="" disabled>— Select a location —</option>
                    <option value="1" selected>Building 1 - Floor 2</option>
                    <option value="2">Warehouse East</option>
                    <option value="3">Central Hub</option>
                    <option value="4">Rooftop Lab</option>
                    <option value="5">Pump Station 3</option>
                    <option value="6">Server Room B</option>
                </select>
                <div class="invalid-feedback" id="locationError"></div>
            </div>

            <!-- Group -->
            <div class="mb-3">
                <label for="group_id" class="form-label">Group</label>
                <select class="form-select" id="group_id" name="group_id">
                    <option value="">— No group —</option>
                    <option value="1" selected>Climate Sensors</option>
                    <option value="2">Energy Monitors</option>
                    <option value="3">Air Quality</option>
                    <option value="4">Industrial</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Update device
                </button>
                <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
            </div>

        </form>
    </div>
</div>
<?php 
if (isset($_SESSION['alertupdate']) ) {
    
   echo $_SESSION['alertupdate'] ;
   unset($_SESSION['alertupdate'] );
}
?>

?>
<script>
    document.getElementById('deviceForm').addEventListener('submit', function (e) {
        let valid = true;

        const name     = document.getElementById('name');
        const serial   = document.getElementById('serial_number');
        const status   = document.getElementById('status');
        const location = document.getElementById('location_id');

        if (name.value.trim() === '') {
            name.classList.add('is-invalid');
            document.getElementById('nameError').textContent = 'Name is required.';
            valid = false;
        } else {
            name.classList.remove('is-invalid');
        }

        if (serial.value.trim() === '') {
            serial.classList.add('is-invalid');
            document.getElementById('serialError').textContent = 'Serial number is required.';
            valid = false;
        } else {
            serial.classList.remove('is-invalid');
        }

        if (status.value === '') {
            status.classList.add('is-invalid');
            document.getElementById('statusError').textContent = 'Status is required.';
            valid = false;
        } else {
            status.classList.remove('is-invalid');
        }

        if (location.value === '') {
            location.classList.add('is-invalid');
            document.getElementById('locationError').textContent = 'Location is required.';
            valid = false;
        } else {
            location.classList.remove('is-invalid');
        }

        if (!valid) e.preventDefault();
    });

    // Clear error on input / change
    ['name', 'serial_number', 'status', 'location_id'].forEach(id => {
        const el = document.getElementById(id);
        el.addEventListener('input',  () => el.classList.remove('is-invalid'));
        el.addEventListener('change', () => el.classList.remove('is-invalid'));
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>