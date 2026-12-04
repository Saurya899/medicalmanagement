<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Suppliers Directory - MediStore Pro</title>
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
            <h4 class="fw-bold mb-1">Suppliers & Wholesale Distributors 🚚</h4>
            <p class="text-muted small mb-0">Manage wholesale vendors, GSTIN credentials, and purchase contracts.</p>
          </div>
          <button class="btn btn-saas-primary btn-sm" onclick="document.getElementById('addSupplierFormCard').classList.toggle('d-none')"><i class="fa-solid fa-plus me-1"></i> Add Supplier</button>
        </div>

        <!-- ADD SUPPLIER FORM CARD (HIDDEN BY DEFAULT) -->
        <div class="card-saas p-4 mb-4 d-none" id="addSupplierFormCard">
          <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
            <h5 class="fw-bold mb-0 text-primary"><i class="fa-solid fa-truck-field-un me-2"></i> Register New Supplier Vendor Form</h5>
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle" onclick="document.getElementById('addSupplierFormCard').classList.add('d-none')"><i class="fa-solid fa-xmark"></i></button>
          </div>
          <form onsubmit="event.preventDefault(); showToast('Supplier Registered','Supplier added to system!','success');">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Agency Company Name</label>
                <input type="text" class="form-control form-control-saas" placeholder="e.g. CareMed Pharma Distributors" required>
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">GSTIN Code</label>
                <input type="text" class="form-control form-control-saas" placeholder="27AAACA12341Z5" required>
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Contact Person</label>
                <input type="text" class="form-control form-control-saas" placeholder="e.g. Suresh Kumar" required>
              </div>
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Email Address</label>
                <input type="email" class="form-control form-control-saas" placeholder="suresh@supplier.com" required>
              </div>
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Phone Helpline</label>
                <input type="tel" class="form-control form-control-saas" placeholder="+91 98000 00000" required>
              </div>
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Total Supply Value (₹)</label>
                <input type="number" step="0.01" class="form-control form-control-saas" placeholder="1250000" required>
              </div>
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Status</label>
                <select class="form-select form-select-saas" required>
                  <option value="Active">Active</option>
                  <option value="Inactive">Inactive</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Office Address</label>
                <input type="text" class="form-control form-control-saas" placeholder="Street, City, State, Pincode">
              </div>
            </div>
            <div class="mt-3 text-end">
              <button type="submit" class="btn btn-saas-primary px-4"><i class="fa-solid fa-check me-1"></i> Register Supplier</button>
            </div>
          </form>
        </div>

        <!-- SUPPLIERS TABLE CARD -->
        <div class="card-saas mb-4">
          <div class="card-saas-body p-0">
            <div class="table-responsive-custom">
              <table class="table table-saas align-middle">
                <thead>
                  <tr>
                    <th>Distributor Agency</th>
                    <th>GSTIN Code</th>
                    <th>Email Contact</th>
                    <th>Phone Number</th>
                    <th>City / Address</th>
                    <th>Total Supply</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md bg-primary-light text-primary avatar-text">AP</div>
                        <div>
                          <h6 class="mb-0 fw-semibold">Apex Pharma Distributors</h6>
                          <small class="text-muted">Contact: Anand Verma</small>
                        </div>
                      </div>
                    </td>
                    <td><code>27AAACA12341Z5</code></td>
                    <td>anand@apexpharma.com</td>
                    <td>+91 98201 44510</td>
                    <td>Andheri East, Mumbai</td>
                    <td class="fw-bold">₹12,45,000</td>
                    <td><span class="badge badge-soft-success">Active</span></td>
                    <td>
                      <button class="btn-action" title="Call"><i class="fa-solid fa-phone"></i></button>
                      <button class="btn-action" title="Edit"><i class="fa-solid fa-pen"></i></button>
                    </td>
                  </tr>

                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md bg-success-light text-success avatar-text">MS</div>
                        <div>
                          <h6 class="mb-0 fw-semibold">MedLife Stockists Pvt Ltd</h6>
                          <small class="text-muted">Contact: Sanjeev Kapoor</small>
                        </div>
                      </div>
                    </td>
                    <td><code>07BBBMS98762Z1</code></td>
                    <td>orders@medlifestock.com</td>
                    <td>+91 98110 33200</td>
                    <td>Connaught Place, New Delhi</td>
                    <td class="fw-bold">₹18,90,000</td>
                    <td><span class="badge badge-soft-success">Active</span></td>
                    <td>
                      <button class="btn-action"><i class="fa-solid fa-phone"></i></button>
                      <button class="btn-action"><i class="fa-solid fa-pen"></i></button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>

      <footer class="mt-auto py-3 px-4 bg-card border-top text-center text-md-start">
        <span class="small text-muted">&copy; 2026 MediStore Pro. Supplier directory hardcoded.</span>
      </footer>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
