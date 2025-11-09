<!DOCTYPE html>
<html lang="nl">

<head>
	<script src="https://kit.fontawesome.com/93e268ec2a.js" crossorigin="anonymous"></script>
<style>
/*--------------------------------------------------------------
# Back to top button
--------------------------------------------------------------*/
.back-to-top {
  position: fixed;
  visibility: hidden;
  opacity: 0;
  right: 15px;
  bottom: 15px;
  z-index: 996;
  background: #106eea;
  width: 40px;
  height: 40px;
  border-radius: 4px;
}

.back-to-top i {
  font-size: 28px;
  color: #fff;
  line-height: 0;
}

.back-to-top:hover {
  background: #3284f1;
  color: #fff;
}

.back-to-top.active {
  visibility: visible;
  opacity: 1;
}

/* @primary: #fd6b21; // Orange */

body { background: black;}
a { color: white; text-decoration: none; }

.arrow {
	position: fixed;
  /* visibility: hidden; */
  opacity: 1;
  left: 50%;
  bottom: 0px;
  z-index: 996;
  transition: all 0.4s;

  text-align: center;
  margin: 8% 0;
}
.bounce {
  -moz-animation: bounce 2s infinite;
  -webkit-animation: bounce 2s infinite;
  animation: bounce 2s infinite;
}

@keyframes bounce {
  0%, 20%, 50%, 80%, 100% {
	 transform: translateY(0);
  }
  40% {
	 transform: translateY(-30px);
  }
  60% {
	 transform: translateY(-15px);
  }
}
</style>
</head>
<body>
	<div class="arrow bounce">
		  <a class="fa fa-arrow-down fa-2x" href="#"></a>
		</div>
</body>
<script>

</script>
</html>