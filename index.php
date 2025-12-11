<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>mira</title>
    <link rel="icon" href="img/น้ำหอม.png">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet"> 
    
    <style>
      body{margin:0;font-family:Inter,system-ui;background:#f5f7fa}

      /* SEARCH BOX STYLE */
      .search-box{
        display:flex;
        align-items:center;
        gap:8px;
        background:#f3f4f6;
        padding:8px 14px;
        border-radius:12px;
        border:1px solid #0055ffff;
        width:300px; /* กำหนดความกว้างของช่องค้นหา */
      }

      .search-box input{
        flex:1;
        border:0;
        background:transparent;
        font-size:15px;
        outline:none;
      }

      .search-box svg{
        width:18px;
        height:18px;
        opacity:0.6;
      }
      
      /* MENU STYLE (จากโค้ดเดิมของคุณ) */
      .menu{
        display:flex;
        gap:20px;
        font-size:15px;
      }

      .menu a{
        text-decoration:none;
        color:#374151;
        font-weight:500;
      }
    </style>
    
  </head>
  <body>
    <nav class="navbar navbar-expand-lg" style="background-color: #FEE9EE ">
        <div class="container-fluid">
          <a class="navbar-brand" href="#">
          <img src="img/น้ำหอม.png" alt="bootstrap" width="40" height="30">
          </a>
          
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          
          <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav w-100">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Home</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Products
                </a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="#">Perfume women</a></li>
                  <li><a class="dropdown-item" href="#">Perfume for men</a></li>
                  <li><a class="dropdown-item" href="#">Review</a></li>
                </ul>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Promotion</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">About us</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Contact us</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Track your order</a>
              </li>
              
              <li class="nav-item ms-auto d-flex align-items-center">
                  <div class="search-box me-3"> 
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" placeholder="ค้นหาสินค้า...">
                  </div>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Login&Sigup</a>
              </li>

            </ul>
          </div>
        </div>
      </nav>

     <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>