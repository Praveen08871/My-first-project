$result=mysqli_query($con,"select * from signin where uname='" . $_POST["uname"] . "' and upass='" . $_POST["upass"] ."' and phone=' " . $_POST["Phone"] . "'");
    

        if(mysqli_num_rows($result)==0)
		{
			echo '<script>';
			echo 'alert("Successfully Stored");';
			
			echo '</script>';
			
		}
		else
		{
			echo '<script>';
			echo 'alert("UserName & PassWord Already Exist");';
			echo '</script>';
		}
  
      }