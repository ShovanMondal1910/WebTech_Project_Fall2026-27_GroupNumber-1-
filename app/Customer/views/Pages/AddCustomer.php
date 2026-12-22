<?php
include "../../controllers/RegistrationController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/CustomerStyle.css"> 
        <title> Customer Registration Form </title>
        <script src="../js/CustomerValidation.js"></script>
    </head>
    <body>
        <img src="../../../admin/Views/logo.png" id="logo" alt="Logo"> 
        <br>

        <h1>Customer Registration Page </h1>
        <form method="post" action="" enctype="multipart/form-data">
        

            <fieldset>
                <legend> Customer Personal Information </legend>
               <table>
                <tr>
                    <td> <label for="CustomerName"> Customer Name :  </label> </td>
                    <td> <input type="text" name="CustomerName" id="CustomerName" for="CustomerName" placeholder="Enter Your Name" value="<?php echo htmlspecialchars($CustomerName); ?>">
                    
                    <span class="error">
                        <?php echo $NameError; ?>
                    </span>

                    <p id="CustomerNameError" class="Errors"></p></td>
                </tr>

               <tr> 
                    <td> <label for="DOB"> Date of Birth : </label></td>
                    <td> <input type ="date" name ="DOB" id="DOB" for="DOB" value="<?php echo htmlspecialchars($DOB); ?>"> 
                     <span class="error">
                        <?php echo $DOBError; ?>
                     </span>

                     <p id="DOBError" class="Errors"></p>
                    </td>
                </tr>

                <tr>
                    <td> <label for="CustomerGender"> Gender : </label></td>
                    <td> <input type="radio" name="gender" id="Male" value="Male"<?php if ($Gender == "Male") echo "checked"; ?>>
                        <label for="Male"> Male</label> 
                        
                        <input type="radio" name="gender" id="Female" value="Female" <?php if ($Gender == "Female") echo "checked"; ?>>
                        <label for="Female"> Female</label>

                    <span class="error">
                        <?php echo $GenderError; ?>
                    </span>


                     <p id="GenderError" class="Errors"></p>
                    </td>
                </tr>

                <tr>
                    <td> <label for="CustomerPhone"> Contact : </label></td>
                    <td> <input type="tel" name="CustomerPhone" id="CustomerPhone" for="CustomerPhone" placeholder="Enter Your Phone Number" value="<?php echo htmlspecialchars($CustomerPhone); ?>">

                     <span class="error">
                        <?php echo $PhoneError; ?>
                     </span>

                     <p id="CustomerPhoneError" class="Errors"></p>
                     </td>
                </tr>
                
                <tr> 
                    <td> <label for="Address"> Address : </label></td>
                    <td> 
                        <textarea name="Address" id="Address" for="Address" cols="20" rows="5" style="resize: none;"><?php echo htmlspecialchars($Address); ?></textarea>

                        <span class="error">
                           <?php echo $AddressError; ?>
                        </span>

                        <p id="AddressError" class="Errors"></p>
                    </td>
                </tr>

                <tr> 
                    <td> <label for="PatientDoc"> Medical History : </label></td>
                    <td> <input type ="file" name ="file" id="medicaldoc" for="medicaldoc"accept=".pdf,.jpg,.jpeg,.png"> 

                    <span class="error">
                        <?php echo $FileError; ?>
                    </span>

                    
                    <p id="fileError" class="Errors"></p>
                    </td>
                </tr>

                <tr>
                    <td><label for="Citizen"> Citizenship : </label> </td>
                    <td>
                        <select name="Citizen" id="Citizen" for="Citizen">
                            <option value=""> Select Country </option>
                             <option value="BD" <?php if ($Citizen == "BD") echo "selected"; ?>>Bangladesh</option>
                             <option value="IND" <?php if ($Citizen == "IND") echo "selected"; ?>>India</option>
                             <option value="PAK" <?php if ($Citizen == "PAK") echo "selected"; ?>>Pakistan</option>
                             <option value="USA" <?php if ($Citizen == "USA") echo "selected"; ?>>USA</option>
                             <option value="UK" <?php if ($Citizen == "UK") echo "selected"; ?>>UK</option>
                             <option value="AUS" <?php if ($Citizen == "AUS") echo "selected"; ?>>Australia</option>
                             <option value="JP" <?php if ($Citizen == "JP") echo "selected"; ?>>Japan</option>
                             <option value="CN" <?php if ($Citizen == "CN") echo "selected"; ?>>China</option>
                             <option value="MR" <?php if ($Citizen == "MR") echo "selected"; ?>>Myanmar</option>
                             <option value="SA" <?php if ($Citizen == "SA") echo "selected"; ?>>Saudi Arabia</option>
                             <option value="SG" <?php if ($Citizen == "SG") echo "selected"; ?>>Singapore</option>
                             <option value="TH" <?php if ($Citizen == "TH") echo "selected"; ?>>Thailand</option>
                             <option value="CA" <?php if ($Citizen == "CA") echo "selected"; ?>>Canada</option>
                             <option value="FR" <?php if ($Citizen == "FR") echo "selected"; ?>>France</option>
                             <option value="GE" <?php if ($Citizen == "GE") echo "selected"; ?>>Germany</option>
                             <option value="SK" <?php if ($Citizen == "SK") echo "selected"; ?>>South Korea</option>
                             <option value="MAL" <?php if ($Citizen == "MAL") echo "selected"; ?>>Malaysia</option>
                             <option value="UAE" <?php if ($Citizen == "UAE") echo "selected"; ?>>UAE</option>
                        </select>

                        <span class="error">
                            <?php echo $CitizenError; ?>
                        </span>
                    
                    <p id="citizenError" class="Errors"></p>
                    </td>
                </tr>
               </table>
            </fieldset>
            <br>
            <fieldset>
                <legend> Login Credentials </legend>
                <table>
                    <tr>
                        <td> <label for="username"> Username: </label> </td>
                        <td> <input type="text" name="username"id="username"placeholder="Enter username"value="<?php echo htmlspecialchars($UserName); ?>"oninput="checkUser()">

                        <span class="error">
                           <?php echo $UserNameError; ?>
                        </span>

                        <span id="userresponse" class="error"></span>
                        </td>
                    </tr>
                    <tr>
                        <td>  <label for="email"> Email : </label> </td>
                        <td> <input type="email" name="email" id="email" for="email" placeholder="Enter Your Email " value="<?php echo htmlspecialchars($Email); ?>">

                        <span class="error">
                            <?php echo $EmailError; ?>
                        </span>
                        
                        <p id="emailError" class="Errors"></p>
                        </td>
                    </tr>
                    <tr>
                        <td> <label for="password"> Password: </label></td>
                        <td> <input type="password" name="password" id="password" for="password" placeholder="Enter user password">

                         <span class="error">
                            <?php echo $PasswordError; ?>
                        </span>
                        
                        <p id="passwordError" class="Errors"></p>
                        </td>

                    </tr>
                </table>
            </fieldset>
            <br>

            <div class="button-group">
                <input type="submit" id="submit" value="Create Customer">
                <input type="reset" id="reset" value="Reset">
            </div>
            <div class="login-link">
                <p>Already have an account? <a href="/WebTech_Project_Fall2026-27_GroupNumber-1-/app/Customer/views/Pages/CustomerLogin.php">Login here</a></p>
            </div>
        </form>
    </body>
    <script src="../js/CustomerValidation.js"></script>
</html>