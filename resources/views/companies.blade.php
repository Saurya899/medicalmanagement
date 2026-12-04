<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pharmaceutical Companies - MediStore Pro</title>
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
            <h4 class="fw-bold mb-1">Pharmaceutical Companies 🏭</h4>
            <p class="text-muted small mb-0">Manage 10 leading pharmaceutical brand partnerships and catalog ties.</p>
          </div>
          <button class="btn btn-saas-primary btn-sm" onclick="document.getElementById('addCompanyFormCard').classList.toggle('d-none')"><i class="fa-solid fa-plus me-1"></i> Add Company</button>
        </div>
         
        {{-- success message  --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        <!-- ADD COMPANY FORM CARD (HIDDEN BY DEFAULT) -->
        <div class="card-saas p-4 mb-4 d-none" id="addCompanyFormCard">
          <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
            <h5 class="fw-bold mb-0 text-primary"><i class="fa-solid fa-building-circle-check me-2"></i> Register New Pharma Brand Company Form</h5>
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle" onclick="document.getElementById('addCompanyFormCard').classList.add('d-none')"><i class="fa-solid fa-xmark"></i></button>
          </div>
          <form action="{{route('company.store')}}" method="post" onsubmit="showToast('Company Saved','New pharma brand added to directory!','success');">
           @csrf
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Company Brand Name</label>
                <input name="companyname" type="text" class="form-control form-control-saas" placeholder="e.g. Lupin Pharmaceuticals" required>
              </div>
              @error('companyname')
                <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Partner Status</label>
                <select name="partenerstatus" class="form-select form-select-saas">
                  <option value="Verified Partner">Verified Partner</option>
                  <option value="Standard Partner">Standard Partner</option>
                </select>
              </div>
              @error('partenerstatus')
                <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Contact Representative</label>
                <input name="contactperson" type="text" class="form-control form-control-saas" placeholder="e.g. Ramesh Saxena" required>
              </div>
               @error('contactperson')
                <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Headquarters Location</label>
                <input name="location" type="text" class="form-control form-control-saas" placeholder="e.g. Mumbai, India" required>
              </div>
              @error('location')
                <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Products Stocked Count</label>
                <input name="stockcount" type="number" class="form-control form-control-saas" placeholder="e.g. 400" required>
              </div>
              @error('stockcount')
                <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Email Address</label>
                <input name="email" type="email" class="form-control form-control-saas" placeholder="contact@company.com">
              </div>
              @error('email')
                <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Phone Helpline</label>
                <input name="phone" type="tel" class="form-control form-control-saas" placeholder="+91 98000 00000">
              </div>
              @error('phone')
                <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-12">
                <label class="form-label small fw-semibold">Company Description & Profile Overview</label>
                <textarea name="desc" class="form-control form-control-saas" rows="2" placeholder="Brief overview about pharmaceutical brand specialization..."></textarea>
              </div>
              @error('desc')
                <div class="text-danger">{{$message}}</div>
              @enderror
            </div>
            <div class="mt-3 text-end">
              <button type="submit" class="btn btn-saas-primary px-4"><i class="fa-solid fa-check me-1"></i> Register Company</button>
            </div>
          </form>
        </div>

        <!-- COMPANIES GRID -->
        <div class="row g-4">
          <div class="col-xl-4 col-md-6">
            <div class="card-saas p-4">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="avatar-lg bg-gradient-primary text-white d-flex align-items-center justify-content-center fs-3 font-bold rounded-4">SP</div>
                <div>
                  <h5 class="fw-bold mb-0">Sun Pharma</h5>
                  <span class="badge badge-soft-success">Verified Partner</span>
                </div>
              </div>
              <p class="small text-muted mb-3">India's largest pharmaceutical company specializing in cardiology and neurology products.</p>
              <div class="card-detail-box p-3 mb-3 small">
                <div class="d-flex justify-content-between mb-1"><span>Products Stocked:</span><strong class="text-main">450 Items</strong></div>
                <div class="d-flex justify-content-between mb-1"><span>Contact Person:</span><strong class="text-main">Amit Deshmukh</strong></div>
                <div class="d-flex justify-content-between mb-1"><span>Location:</span><strong class="text-main">Mumbai, India</strong></div>
                <div class="d-flex justify-content-between mb-1"><span>Email:</span><strong class="text-main">info@sunpharma.com</strong></div>
                <div class="d-flex justify-content-between"><span>Phone:</span><strong class="text-main">+91 22 4324 4324</strong></div>
              </div>
              <a href="medicines.html" class="btn btn-sm btn-outline-primary w-100 rounded-pill">View Products</a>
            </div>
          </div>

          <div class="col-xl-4 col-md-6">
            <div class="card-saas p-4">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="avatar-lg bg-gradient-success text-white d-flex align-items-center justify-content-center fs-3 font-bold rounded-4">CP</div>
                <div>
                  <h5 class="fw-bold mb-0">Cipla Ltd</h5>
                  <span class="badge badge-soft-success">Verified Partner</span>
                </div>
              </div>
              <p class="small text-muted mb-3">Global pharmaceutical giant known for respiratory, anti-retroviral, and OTC drugs.</p>
              <div class="card-detail-box p-3 mb-3 small">
                <div class="d-flex justify-content-between mb-1"><span>Products Stocked:</span><strong class="text-main">380 Items</strong></div>
                <div class="d-flex justify-content-between mb-1"><span>Contact Person:</span><strong class="text-main">Rohan Mehta</strong></div>
                <div class="d-flex justify-content-between mb-1"><span>Location:</span><strong class="text-main">Mumbai, India</strong></div>
                <div class="d-flex justify-content-between mb-1"><span>Email:</span><strong class="text-main">contact@cipla.com</strong></div>
                <div class="d-flex justify-content-between"><span>Phone:</span><strong class="text-main">+91 22 2482 6000</strong></div>
              </div>
              <a href="medicines.html" class="btn btn-sm btn-outline-primary w-100 rounded-pill">View Products</a>
            </div>
          </div>
        </div>
      </main>

      <footer class="mt-auto py-3 px-4 bg-card border-top text-center text-md-start">
        <span class="small text-muted">&copy; 2026 MediStore Pro. Pharma Companies Form & Grid.</span>
      </footer>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
