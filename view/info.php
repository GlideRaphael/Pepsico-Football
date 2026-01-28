<link rel="stylesheet" href="assets/css/info.css?v=<?= rand() ?>">

<div class="container-conteudo" onclick="window.location.href='game'">

    <img class="info-explicacao" src="assets/img/game/info-explicacao.png">
    <img class="pts-30" src="assets/img/game/30-pontos.png">
    <img class="pts-50" src="assets/img/game/50-pontos.png">
    <img id="lado70e" src="assets/img/game/70-pontosE.png">
    <img id="lado70d" src="assets/img/game/70-pontos.png">
    <img class="bg-gol" src="assets/img/bg-campo-info.jpg">


</div>

<script type="text/javascript">
    // setTimeout(trocarTela, 6000);



    function trocarTela() {
        window.location.href = "game";
    }

    setTimeout(function() {
        $(".pts-30").show("fade", 500)
    }, 500)
    setTimeout(function() {
        $(".pts-50").show("fade", 500)
    }, 1000)
    setTimeout(function() {
        $("#lado70e").show("fade", 500)
    }, 2000)
    setTimeout(function() {
        $("#lado70d").show("fade", 500)
    }, 2000)
    setTimeout(function() {
        $("#lado100d").show("fade", 500)
    }, 3000)
    setTimeout(function() {
        $("#lado100e").show("fade", 500)
    }, 3000)
</script>