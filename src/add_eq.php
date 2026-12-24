<?php
  session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Equipment</title>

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

    <h1 class="h3 fw-semibold text-secondary mb-4">
        <i class="bi bi-plus-circle me-2"></i>Add equipment
    </h1>

    <div class="card p-4">
        <form id="deviceForm" method="post" action="save.php" novalidate>
            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label">
                    Name <span class="required-star">*</span>
                </label>
                <input type="text" class="form-control" id="name" name="name"
                       maxlength="150" placeholder="e.g. Temperature Sensor A1" required>
                <div class="invalid-feedback" id="nameError"></div>
            </div>

            <!-- Serial number -->
            <div class="mb-3">
                <label for="serial_number" class="form-label">
                    Serial number <span class="required-star">*</span>
                </label>
                <input type="text" class="form-control" id="serial_number" name="serial_number"
                       maxlength="100" placeholder="e.g. TS-2024-001" required>
                <div class="invalid-feedback" id="serialError"></div>
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label for="status" class="form-label">
                    Status <span class="required-star">*</span>
                </label>
                <select class="form-select" id="status" name="status" required>
                    <option value="" selected disabled>— Select a status —</option>
                    <option value="Online">Online</option>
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
                    <option value="" selected disabled>— Select a location —</option>
                    <option value=1>Building 1 - Floor 2</option>
                    <option value=2>Warehouse East</option>
                    <option value=3>Central Hub</option>
                    <option value=4>Rooftop Lab</option>
                    <option value=5>Pump Station 3</option>
                    <option value=6>Server Room B</option>
                </select>
                <div class="invalid-feedback" id="locationError"></div>
            </div>

            <!-- Group -->
            <div class="mb-3">
                <label for="group_id" class="form-label">
                    Group
                </label>
                <select class="form-select" id="group_id" name="group_id">
                    <option value="" selected>— No group —</option>
                    <option value=1>Climate Sensors</option>
                    <option value=2>Energy Monitors</option>
                    <option value=3>Air Quality</option>
                    <option value=4>Industrial</option>
                </select>
                <div class="invalid-feedback" id="groupError"></div>
            </div>

            <!-- Actions -->
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Save device
                </button>
                <a href="index.html" class="btn btn-outline-secondary">Cancel</a>
            </div>

        </form>
    </div>
</div>


<?php
  
if (isset($_SESSION['alert'])) {

  echo $_SESSION['alert'];
  unset($_SESSION['alert']);
} 
// elseif (isset($_SESSION['alertsuccess'] )) {
//     echo $_SESSION['alertsuccess'];
//     unset($_SESSION['alertsuccess']);
//     header('Location: index.php');
//     exit;
// }

?>
 <script>   
    // Client-side validation only — shows Bootstrap's native invalid-feedback
    document.getElementById('deviceForm').addEventListener('submit', function (e) {
        let valid = true;

        const name = document.getElementById('name');
        const serial = document.getElementById('serial_number');
        const status = document.getElementById('status');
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

        if (status.value === '' ) {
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

    // Clear error on input
    ['name', 'serial_number', 'status', 'location_id'].forEach(id => {
        const el = document.getElementById(id);
        el.addEventListener('input', () => el.classList.remove('is-invalid'));
        el.addEventListener('change', () => el.classList.remove('is-invalid'));
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>