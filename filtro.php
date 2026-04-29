<!DOCTYPE html>
<html lang="es">

	<!-- <head>
		<title>Filtrando elementos por categorias</title>
	
		<link rel="stylesheet" href="css/filtros.css">
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">
	
		<script src="JS/jquery-3.2.1.js"></script>
		<script src="JS/filtro.js"></script>
	</head> -->
	
<?php include 'GENERAL/head.php'; ?>


<body>

<?php include 'GENERAL/header.php'; ?>

	<div class="wrap">
		<h1>Escoge un producto</h1>
		<div class="store-wrapper">
			<div class="category_list">
				<a href="#" class="category_item" category="all">Todo</a>
				<a href="#" class="category_item" category="Hoteles">Hoteles y Hosterias</a>
				<a href="#" class="category_item" category="Restaurant">Restaurant</a>
				<a href="#" class="category_item" category="BarDiscoteca">Bar - Discotecas</a>
				<a href="#" class="category_item" category="Paradores">Paradores</a>
				<a href="#" class="category_item" category="DepExt">Deportes Ext</a>
				<a href="#" class="category_item" category="OpeTur">Operadores T</a>
			</div>
			<section class="products-list">

<!-- CATEGORIA RESTAURANT  products-list .product-item-->

				<div class="product-item" category="Restaurant">
					<img src="IMGFILTRO/PLI.webp" alt="">
					<a href="https://www.facebook.com/laitalianapizza">La Italiana Pizza</a>
				</div>

<!-- CATEGORIA BAR Discotecas  products-list .product-item-->

				<div class="product-item" category="BarDiscoteca">
					<img src="IMGFILTRO/Arazha.webp" alt="">
					<a href="https://www.facebook.com/ArazhaDiscotecaBar">Arazhá Discoteca</a>
				</div>

<!-- CATEGORIA HOTELES -->
				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/PiedraAmazonica"> <img src="IMGFILTRO/PA.webp" alt="">  <br> Piedra Amazonica</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/profile.php?id=100083340160964"> <img src="IMGFILTRO/LogoVP.webp" alt="">  <br> My House in Macas</a>
				</div>
				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/wakan.ea"> <img src="IMGFILTRO/Wakan.webp" alt="">  <br>Wakan Espírutu Amazónica</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/HotelLaHeliconea"> <img src="IMGFILTRO/LogoHH.webp" alt="">  <br> Hotel Heliconia</a>
				</div>
				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/HotelSplenditMacas"> <img src="IMGFILTRO/Splendit.webp" alt=""> <br> Hotel Splendit</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/hotelmanzanarealec"> <img src="IMGFILTRO/MR.webp" alt=""> <br> Hotel Manzana Real</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="sanandres.html"> <img src="IMGFILTRO/SA.webp" alt=""> <br> Hosteria San Andres</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/angeleshotelmacasms"> <img src="IMGFILTRO/LA.webp" alt=""> <br> Hotel los Angeles</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/hostalonixkala"> <img src="IMGFILTRO/OK.webp" alt=""> <br> Hotel Onix Kala</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/HotelNivel5"> <img src="IMGFILTRO/Nivel5.webp" alt=""> <br> Hotel Nivel5</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/HostalLosCopales"> <img src="IMGFILTRO/HLC.webp" alt=""> <br> Hotel los Copales</a>
				</div>
				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/pages/Lucelinda-Hosteria/128477807322983"> <img src="IMGFILTRO/HL.webp" alt=""> <br> Hosteria Lucelinda</a>
				</div>

<!-- CATEGORIA PARADORES -->
				<div class="product-item" category="Paradores">
					<img src="IMGFILTRO/LogoVP.webp" alt="">
					<a href="#">My House in Macas</a>
				</div>

<!-- CATEGORIA OPERADORES TURISTICOS -->
				<div class="product-item" category="OpeTur">
					<img src="IMGFILTRO/LogoAV.webp" alt="">
					<a href="https://www.amazoniaviajes.com/">Amazonia Viajes</a>
				</div>

				
				<div class="product-item" category="OpeTur">
					<img src="IMGFILTRO/LS.webp" alt="">
					<a href="https://www.facebook.com/tsuirimtravel">Tsuirim viajes</a>
				</div>


				<div class="product-item" category="Paradores">
					<img src="IMGFILTRO/LogoFP.webp" alt="">
					<a href="#">Finca Maria Merenciana</a>
				</div>


				<div class="product-item" category="DepExt">
					<img src="IMGFILTRO/LogoLCh.webp" alt="">
					<a href="https://chiguaza.com/">Laberintos del Chiguaza</a>
				</div>
				<div class="product-item" category="monitores">
					<img src="IMGFILTRO/" alt="">
					<a href="#">Libre</a>
				</div>


				<div class="product-item" category="audifonos">
					<img src="IMGFILTRO/" alt="">
					<a href="#">Libre</a>
				</div>



			</section>
		</div>
	</div>

	<?php include 'GENERAL/footer.php'; ?>

	<script src="JS/jquery-3.2.1.js"></script>
		<script src="JS/filtro.js"></script>

</body>

</html>