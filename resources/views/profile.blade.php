<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Profile - MediStore Pro</title>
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
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card-saas p-4 text-center">
              <div class="position-relative d-inline-block mx-auto mb-3">
                <img id="profileAvatarImg" src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=300&q=80" class="avatar-lg rounded-circle shadow" style="width: 120px; height: 120px; object-fit: cover;">
                <button type="button" class="btn btn-sm btn-primary rounded-circle position-absolute bottom-0 end-0 p-2 shadow" style="width: 36px; height: 36px;" onclick="document.getElementById('avatarUploadInput').click()" title="Upload Photo">
                  <i class="fa-solid fa-camera"></i>
                </button>
                <input type="file" id="avatarUploadInput" class="d-none" accept="image/*" onchange="if(this.files[0]){ document.getElementById('profileAvatarImg').src = URL.createObjectURL(this.files[0]); showToast('Photo Preview','New profile image selected!','info'); }">
              </div>
              <h5 class="fw-bold mb-1">Dr. Rajesh Sharma</h5>
              <span class="badge badge-soft-primary mb-3">Super Pharmacist</span>
              <p class="small text-muted mb-3">Registered Senior Pharmacist & Store Administrator.</p>
              <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="document.getElementById('avatarUploadInput').click()">
                <i class="fa-solid fa-upload me-1"></i> Change Profile Photo
              </button>
            </div>
          </div>
          <div class="col-md-8">
            <div class="card-saas p-4">
              <h5 class="fw-bold mb-3"><i class="fa-solid fa-user-pen text-primary me-2"></i> Pharmacist Profile Account Form</h5>
              <form onsubmit="event.preventDefault(); showToast('Profile Saved','Account info updated!','success');">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">First Name</label>
                    <input type="text" class="form-control form-control-saas" value="Rajesh" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Last Name</label>
                    <input type="text" class="form-control form-control-saas" value="Sharma" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Role / Designation</label>
                    <input type="text" class="form-control form-control-saas" value="Super Pharmacist" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Email Address</label>
                    <input type="email" class="form-control form-control-saas" value="rajesh@medistore.com" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Phone Helpline</label>
                    <input type="tel" class="form-control form-control-saas" value="+91 98765 43210" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Upload Profile Image</label>
                    <input type="file" class="form-control form-control-saas" accept="image/*" onchange="if(this.files[0]){ document.getElementById('profileAvatarImg').src = URL.createObjectURL(this.files[0]); }">
                  </div>
                </div>
                <div class="mt-4 text-end">
                  <button type="submit" class="btn btn-saas-primary px-4"><i class="fa-solid fa-check me-1"></i> Update Account</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </main>

      <footer class="mt-auto py-3 px-4 bg-card border-top text-center text-md-start">
        <span class="small text-muted">&copy; 2026 MediStore Pro. Pharmacist Profile.</span>
      </footer>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
