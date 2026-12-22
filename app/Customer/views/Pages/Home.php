<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/CustomerHome.css"> 
        <title> Medi-Life Pharma | Home </title>
    </head>
    <body>

        <header>
            <div class="logo">
                <img src="../photos/HomeLogo.jpg" id="logo" alt="Logo">


            </div>

            <nav>
                <a href="Home.html"  class="active">Home</a>
                <a href="medicines.html">Medicines</a>
                <a href="cart.html">My Cart</a>
                <a href="orders.html">My Orders</a>
                <div class="dropdown">
                <a href="#">Customer ▼</a>
                <div class="dropdown">
               <button class="dropbtn" onclick="toggleCustomerMenu()"> Customer ▼</button>

               <div class="dropdown-content" id="customerMenu">
                 <a href="AddCustomer.php">Add Customer</a>
                 <a href="SearchCustomer.php">Search Customer</a>
                 <a href="ViewCustomers.php">View All Customers</a>
                 <a href="UpdateCustomer.php">Update Customer</a>
                 <a href="DeleteCustomer.php">Delete Customer</a>
              </div>
              </div>
                <a href="../../controllers/LogoutController.php">Logout</a>
            </nav>
        </header>

        <div class ="welcome-section">
            
                <h1>Your Health, Our Priority</h1>
                <p>Find the medicines you need, easily and safely.</p>

                <div class="search-box">
                    <input type="text" placeholder="Search for medicines...">
                    <button type="button">Search</button>
                </div>
                
            
        </div>

        <div class="content-section">

            <h2>━━━━━Medicine Categories━━━━━</h2>
            <div class ="category-list">

                <div class="category">
                    <div class="emoji">💊</div>
                    <h3>Tablets</h3>
                </div>

                
                <div class="category">
                    <div class="emoji">🧴</div>
                    <h3>Syrups</h3>
                </div>

                <div class="category">
                    <div class="emoji">💉</div>
                    <h3>Injectables</h3>
                </div>

                <div class="category">
                    <div class="emoji">🧰</div>
                    <h3>First Aid</h3>
                </div>

                 <div class="category">
                    <div class="emoji">🩺</div>
                    <h3>Healthcare</h3>
                </div>
        </div>

        </div>


        

        