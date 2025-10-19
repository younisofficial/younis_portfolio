<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Works - Muhammad Younis</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Tailwind for soft gradient utilities -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #eef2ff, #f8fafc);
      min-height: 100vh;
    }
    .project-card {
      transition: all 0.4s ease;
      border-radius: 20px;
      border: none;
      background: #fff;
    }
    .project-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
    }
    .btn-custom {
      border-radius: 50px;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background-color: #4f46e5;
      color: #fff !important;
    }
  </style>
</head>
<body>

  <section class="py-5">
    <div class="container text-center mb-5">
      <h1 class="text-4xl font-bold text-indigo-700">My Professional Projects</h1>
      <p class="text-gray-600 mt-3">
        A showcase of live websites and applications I’ve worked on using Laravel, Tailwind, and modern web technologies.
      </p>
    </div>

    <div class="container">
      <div class="row g-4">
        
        <!-- Netopz -->
        <div class="col-md-6 col-lg-3">
          <div class="card project-card h-100 shadow-lg">
            <div class="card-body text-center p-4">
              <h5 class="card-title fw-bold text-indigo-600">Netopz</h5>
              <p class="card-text text-gray-700">
                A modern business platform offering IT services and software solutions globally.
              </p>
              <a href="https://netopz.com" target="_blank" class="btn btn-outline-primary btn-custom">Visit Website</a>
            </div>
          </div>
        </div>

        <!-- RestroManage -->
        <div class="col-md-6 col-lg-3">
          <div class="card project-card h-100 shadow-lg">
            <div class="card-body text-center p-4">
              <h5 class="card-title fw-bold text-indigo-600">RestroManage</h5>
              <p class="card-text text-gray-700">
                A complete restaurant management system for handling orders, menus, and billing.
              </p>
              <a href="https://restromanage.com" target="_blank" class="btn btn-outline-primary btn-custom">Visit Website</a>
            </div>
          </div>
        </div>

        <!-- Zaha Global -->
        <div class="col-md-6 col-lg-3">
          <div class="card project-card h-100 shadow-lg">
            <div class="card-body text-center p-4">
              <h5 class="card-title fw-bold text-indigo-600">Zaha Global</h5>
              <p class="card-text text-gray-700">
                A Germany-based global business network connecting brands and companies worldwide.
              </p>
              <a href="https://zahaglobal.co" target="_blank" class="btn btn-outline-primary btn-custom">Visit Website</a>
            </div>
          </div>
        </div>

        <!-- Ultimate Logix -->
        <div class="col-md-6 col-lg-3">
          <div class="card project-card h-100 shadow-lg">
            <div class="card-body text-center p-4">
              <h5 class="card-title fw-bold text-indigo-600">Ultimate Logix</h5>
              <p class="card-text text-gray-700">
                A creative software house focused on modern web solutions, apps, and training.
              </p>
              <a href="https://ultimatelogix.com" target="_blank" class="btn btn-outline-primary btn-custom">Visit Website</a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <footer class="text-center py-4 mt-5 border-t">
    <p class="text-gray-600 mb-0">© {{ date('Y') }} Muhammad Younis — All Rights Reserved.</p>
  </footer>

</body>
</html>
