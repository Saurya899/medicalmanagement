<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Directory - MediStore Pro</title>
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
            <h4 class="fw-bold mb-1">Customer Profiles Directory 👤</h4>
            <p class="text-muted small mb-0">Manage 1,850 registered store customers, prescriptions, and purchase histories.</p>
          </div>
          <button class="btn btn-saas-primary btn-sm" onclick="document.getElementById('addCustomerFormCard').classList.toggle('d-none')"><i class="fa-solid fa-plus me-1"></i> Add Customer</button>
        </div>

        <!-- ADD CUSTOMER FORM CARD (HIDDEN BY DEFAULT) -->
        <div class="card-saas p-4 mb-4 d-none" id="addCustomerFormCard">
          <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
            <h5 class="fw-bold mb-0 text-primary"><i class="fa-solid fa-id-card me-2"></i> Register New Customer Profile Form</h5>
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle" onclick="document.getElementById('addCustomerFormCard').classList.add('d-none')"><i class="fa-solid fa-xmark"></i></button>
          </div>
          <form onsubmit="event.preventDefault(); showToast('Customer Registered','New customer added to database!','success');">
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Customer Full Name</label>
                <input type="text" class="form-control form-control-saas" placeholder="e.g. Ramesh Iyer" required>
              </div>
              <div class="col-md-2">
                <label class="form-label small fw-semibold">Gender</label>
                <select class="form-select form-select-saas"><option>Male</option><option>Female</option></select>
              </div>
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Phone Number</label>
                <input type="tel" class="form-control form-control-saas" placeholder="+91 98000 00000" required>
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Email Address</label>
                <input type="email" class="form-control form-control-saas" placeholder="ramesh@gmail.com">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Orders Count</label>
                <input type="number" class="form-control form-control-saas" placeholder="e.g. 10">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Total Spend (₹)</label>
                <input type="number" step="0.01" class="form-control form-control-saas" placeholder="e.g. 5000">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Member Status</label>
                <select class="form-select form-select-saas">
                  <option value="Regular">Regular</option>
                  <option value="VIP Member">VIP Member</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">City Address</label>
                <input type="text" class="form-control form-control-saas" placeholder="Residential Street Address, City">
              </div>
            </div>
            <div class="mt-3 text-end">
              <button type="submit" class="btn btn-saas-primary px-4"><i class="fa-solid fa-check me-1"></i> Save Customer Profile</button>
            </div>
          </form>
        </div>

        <!-- CUSTOMERS TABLE CARD -->
        <div class="card-saas mb-4">
          <div class="card-saas-body p-0">
            <div class="table-responsive-custom">
              <table class="table table-saas align-middle">
                <thead>
                  <tr>
                    <th>Customer Name</th>
                    <th>Gender</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>City Address</th>
                    <th>Orders Count</th>
                    <th>Total Spend</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-3">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80" alt="Avatar" class="avatar-md">
                        <div>
                          <h6 class="mb-0 fw-semibold">Ananya Gupta</h6>
                          <small class="text-muted">ID: #CUST-901</small>
                        </div>
                      </div>
                    </td>
                    <td><span class="badge badge-soft-purple">Female</span></td>
                    <td>+91 98765 43210</td>
                    <td>ananya.g@gmail.com</td>
                    <td>Bandra West, Mumbai</td>
                    <td><span class="badge badge-soft-primary">18 Orders</span></td>
                    <td class="fw-bold text-success">₹14,250</td>
                    <td><span class="badge badge-soft-success">VIP Member</span></td>
                    <td>
                      <a href="sales.html" class="btn-action" title="View Invoices"><i class="fa-solid fa-receipt"></i></a>
                    </td>
                  </tr>

                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-3">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80" alt="Avatar" class="avatar-md">
                        <div>
                          <h6 class="mb-0 fw-semibold">Vikram Malhotra</h6>
                          <small class="text-muted">ID: #CUST-902</small>
                        </div>
                      </div>
                    </td>
                    <td><span class="badge badge-soft-info">Male</span></td>
                    <td>+91 98123 77890</td>
                    <td>vikram.m@yahoo.com</td>
                    <td>Green Park, New Delhi</td>
                    <td><span class="badge badge-soft-primary">12 Orders</span></td>
                    <td class="fw-bold text-success">₹9,800</td>
                    <td><span class="badge badge-soft-success">Regular</span></td>
                    <td><a href="#" class="btn-action"><i class="fa-solid fa-receipt"></i></a></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>

      <footer class="mt-auto py-3 px-4 bg-card border-top text-center text-md-start">
        <span class="small text-muted">&copy; 2026 MediStore Pro. Customer Directory embedded.</span>
      </footer>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
