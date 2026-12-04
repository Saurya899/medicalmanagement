<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Change Password - MediStore Pro</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="app-wrapper">

    <!-- SIDEBAR -->
    @include('include.sidebar')

    <!-- MAIN CONTENT -->
    <div class="main-content">
     @include('include.header')
      <!-- BODY -->
      <main class="page-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
          <div>
            <h4 class="fw-bold mb-1">Change Password & Security 🔐</h4>
            <p class="text-muted small mb-0">Update your admin credentials, current password and account security preferences.</p>
          </div>
          <button class="btn btn-saas-primary btn-sm" onclick="document.getElementById('changePasswordFormCard').classList.toggle('d-none')"><i class="fa-solid fa-plus me-1"></i> Change Password</button>
        </div>

        <!-- CHANGE PASSWORD FORM CARD (HIDDEN BY DEFAULT) -->
        <div class="card-saas p-4 mb-4 d-none" id="changePasswordFormCard">
          <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
            <h5 class="fw-bold mb-0 text-primary"><i class="fa-solid fa-key me-2"></i> Change Password Form</h5>
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle" onclick="document.getElementById('changePasswordFormCard').classList.add('d-none')"><i class="fa-solid fa-xmark"></i></button>
          </div>
          <form onsubmit="event.preventDefault(); showToast('Password Updated','Your account password has been changed successfully!','success');">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Current Password</label>
                <input type="password" class="form-control form-control-saas" placeholder="Enter current password" required>
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">New Password</label>
                <input type="password" class="form-control form-control-saas" placeholder="Enter new strong password" required>
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Confirm New Password</label>
                <input type="password" class="form-control form-control-saas" placeholder="Re-enter new password" required>
              </div>
            </div>
            <div class="mt-4 text-end">
              <button type="submit" class="btn btn-saas-primary px-4"><i class="fa-solid fa-shield-halved me-1"></i> Update Password</button>
            </div>
          </form>
        </div>

        <!-- ACCOUNT SECURITY STATUS CARD -->
        <div class="row g-4">
          <div class="col-md-6">
            <div class="card-saas p-4 h-100">
              <h5 class="fw-bold mb-3"><i class="fa-solid fa-user-shield text-success me-2"></i> Account Security Status</h5>
              <div class="card-detail-box p-3 mb-3">
                <div class="d-flex justify-content-between mb-2"><span>Account Admin:</span><strong class="text-main">Dr. Rajesh Sharma</strong></div>
                <div class="d-flex justify-content-between mb-2"><span>Last Password Change:</span><strong class="text-main">15 Days ago</strong></div>
                <div class="d-flex justify-content-between mb-2"><span>2-Factor Authentication:</span><span class="badge badge-soft-success">Enabled</span></div>
                <div class="d-flex justify-content-between"><span>Active Session:</span><span class="badge badge-soft-primary">Chrome on Windows</span></div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card-saas p-4 h-100">
              <h5 class="fw-bold mb-3"><i class="fa-solid fa-lock text-warning me-2"></i> Password Guidelines</h5>
              <ul class="small text-muted mb-0 ps-3">
                <li class="mb-2">Minimum 8 characters length required</li>
                <li class="mb-2">Must contain at least 1 uppercase & 1 lowercase letter</li>
                <li class="mb-2">Include at least 1 number (0-9) and 1 special symbol (@, #, $)</li>
                <li>Avoid using easily guessable words or personal information</li>
              </ul>
            </div>
          </div>
        </div>

      </main>

      <footer class="mt-auto py-3 px-4 bg-card border-top text-center text-md-start">
        <span class="small text-muted">&copy; 2026 MediStore Pro. Change Password & Security.</span>
      </footer>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
