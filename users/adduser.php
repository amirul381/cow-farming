<?php
	$dsn = "mysql:host=localhost;dbname=crdgrdao_cow";
	$username = "crdgrdao_crdc";
	$password = "&KywQGX]R1yH";
	$link = new PDO($dsn, $username, $password);

	if(isset($_POST['submit'])){
	
	$username = $_POST['username'];
	$phone = $_POST['phone'];
	$email = $_POST['email'];
	$password =$_POST['password'];
	$loginas =$_POST['loginas'];
	
	$sql= "insert into users (username, phone, email, password, loginas)
		   values(:username, :phone, :email, :password, :loginas)";
	$stmt =$link->prepare($sql);
	$stmt->bindValue(":username", $username );
	$stmt->bindValue(":phone", $phone );
	$stmt->bindValue(":email", $email );
	$stmt->bindValue(":password", $password );
	$stmt->bindValue(":loginas", $loginas );
	$stmt->execute();

	header("location:adduser.php?getmsg=".urlencode("<h6 style='color:green'>You are Registered successfully</h6>"));
	

}





?>





<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Register - CRDC</title>
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous"></script>
    </head>
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-7">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Create Account</h3></div>
									<?php if(isset($_GET['getmsg'])){
										echo $_GET['getmsg'];
									} ?>
                                    <div class="card-body">
                                        <form action="" method="POST">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <input class="form-control" id="inputFirstName" type="text" name="username" placeholder="Enter username" />
                                                        <label for="inputusername">User Name</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating">
                                                        <input class="form-control" id="inputLastName" type="text" Name="phone" placeholder="Enter Mobile Number" />
                                                        <label for="inputphone">Mobile Number</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputEmail" type="email"  name="email" placeholder="name@example.com" />
                                                <label for="inputEmail">Email address</label>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <input class="form-control" id="inputPassword" type="password" name="password" placeholder="Create a password" />
                                                        <label for="inputPassword">Password</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class=" mb-3 mb-md-0">
													 <label>Login As</label>
													<select name="loginas" class="form-control">
														<option selected disabled>Select One</option>
														<option value="Admin">Admin</option>
														<option value="User">User</option>
													</select>
                                                       
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-4 mb-0">
                                                <button type="submit" class="btn btn-primary btn-block" name="submit">Create Account</a></button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="card-footer text-center py-3">
                                        <div class="small"><a href="index.php">Have an account? Go to login</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            <div id="layoutAuthentication_footer">
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; All Rights reserved by crdc-rda.org</div>
                            <div>
                                <span>Developed By-Md.Amirul Islam-01676817381</span>
                                
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
    </body>
</html>
