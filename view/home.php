<!-- INICIO: Configuração para sair da aplicação -->
<iframe style="position: absolute;z-index: 999; left: 0px; top: 0px; width: 310px;height: 390px; border: 0px; background-color: rgba(0,0,0,0);" src="assets/configuracao/"></iframe>
<!-- FIM: Configuração para sair da aplicação -->
<link rel="stylesheet" href="assets/css/home.css?v=<?= rand() ?>">
<link rel="stylesheet" href="assets/css/ball.css">

<div class="container-conteudo" ontouchstart="window.location.href='info'">
	<img class="placa-livelo" src="assets/img/arena-placa.png">
	<img class="bg-campo" src="assets/img/bg-campo.jpg">
	<img class="marcas" src="assets/img/marcas.png">

	<div class="logo"><img src="assets/img/final/logo.png"></div>

	<div class="texto-home">CHUTE AO GOL</div>


	<div class="box"><b></b></div>
</div>

<div class='txtChute text-gradient'>
	chute a bola para iniciar
</div>

<script type="text/javascript">
	setTimeout(animarInicio, 200);

	function animarInicio() {
		$(".placa-livelo").show("slide", {
			direction: "up"
		},1000);
		$(".texto-home").delay(1000).show("fade",700);
		$(".logo").delay(1500).show("fade",500);
		$(".marcas").delay(1500).show("fade",500);
		$(".txtChute").delay(2000).show("blind",{direction:"left"},1000);
	
	}


	
</script>