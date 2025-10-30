<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel</title>
    <link rel="stylesheet" href="../../assets/CSS/index.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Text&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>


<!-- Modal de erro de data -->
    <div id="modal-data-error" class="modal-sucesso" aria-hidden="true">
        <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="modal-data-error-title">
            <button id="close-modal-data" class="close-modal" aria-label="Fechar">&times;</button>
            <h3 id="modal-data-error-title">Data inválida</h3>
            <p id="modal-data-error-message"></p>
        </div>
    </div>
<!-- Modal de sucesso email -->
    <div id="modal-sucesso" class="modal-sucesso">
    <div class="modal-content">
        <span id="close-modal" class="close-modal">&times;</span>
        <p>Email cadastrado com sucesso!</p>
    </div>
    </div>

<body>
    <div><img id="fundo-cabana" src="../../assets/images/fundo-cabana-pagina.jpg" alt=""></div>
    <header>
            <div class="conteudo-navbar">
                <img class="logo" src="../../assets/images/logo.png" alt="logo do site">
                <div class="navbar">
                    <ul class="itens-nav">
                        <li><a href="#">home</a></li>
                        <li><a href="#">post detail</a></li>
                        <li><a href="#">pages</a></li>
                        <li><a href="#">projects</a></li>
                        <li><a href="#">shortcodes</a></li>
                    </ul>
                </div>
            </div>
    </header>

    
    <div class="page-container">

        <!-- Container Area de Reserva -->
        <div class="area-reserva">
            <h2 id="titulo-reserva">Reserva</h2>

            <form action="dados_reserva.php" method="post">
                <div class="dados-reserva">
                    <div class="entrada-saida">
                        <p>Entrada/Saída</p>
                        <div class="imput-data">
                            <input id="data_entrada" class="inp"
                                type="text"
                                name="data_entrada"
                                placeholder=" ➜ Entrada"
                                required
                                onfocus="this.type='date'"
                                onblur="if(!this.value) this.type='text'">

                            <input id="data_saida" class="inp2"
                                type="text"
                                name="data_saida"
                                placeholder=" ➜ Saída"
                                required
                                onfocus="this.type='date'"
                                onblur="if(!this.value) this.type='text'">
                        </div>

                    </div>

                    <div class="dados-quarto">
                        <p>Quarto</p>
                        <select name="tipo_quarto" id="selecao-quarto" required>
                            <option value="Standard">Standard</option>
                            <option value="Luxo">Luxo</option>
                            <option value="Suíte">Suíte</option>
                        </select>
                    </div>

                    <div class="adulto">
                        <p>Adulto</p>
                        <select name="adulto" id="num-adulto" required>
                            <option value="" disabled selected>Adulto</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                        </select>
                    </div>

                    <div class="crianca">
                        <p>Criança</p>
                        <select name="crianca" id="num-crianca" required>
                            <option value="" disabled selected>Criança</option>
                            <option value="0">0</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                        </select>
                    </div>

                    <button id="botao-reserva" type="submit">ENVIAR</button>
                </div>
            </form>
        </div> 


        <!-- Container informações de vantagens -->
        <div>
            <div class=container-sobre>
                <div class="area-escrita">
                    <h1>Sobre</h1>
                    <h2 id="back-sobre">SOBRE</h2>
                    <div id="barra"></div>
                    <p1 id="p1">We will be so proud to be our guest.Lorem Ipsum is simply
                        dummy text of the printing.</p1>
                    <p2 id="p2">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                        has been the typesetting industry's standard dummy text ever since the when.Lorem
                        Ipsum is simply dummy text of the printing and typesetting industry.</p2>
                    <div class="grid-container">
                        <div class="q1">
                            <img class="img-padronizada" src="../../assets/images/icon-bandeja.png" alt="">
                            <div>
                                <h2>Restaurante</h2>
                                <p class="txt-padrao">Lorem ipsum dolor sit
                                    piscing sed nonmy</p>
                            </div>
                        </div>
                        <div class="q2">
                            <img class="img-padronizada" src="../../assets/images/icon-spa.png" alt="">
                            <div>
                                <h2>Wellness & Spa</h2>
                                <p class="txt-padrao">Lorem ipsum dolor sit
                                    piscing sed nonmy</p>
                            </div>
                        </div>
                        <div class="q3">
                            <img class="img-padronizada" src="../../assets/images/icon-wifi.png" alt="">
                            <div>
                                <h2>Free Wifi</h2>
                                <p class="txt-padrao">Lorem ipsum dolor sit
                                    piscing sed nonmy</p>
                            </div>
                        </div>
                        <div class="q4">
                            <img class="img-padronizada" src="../../assets/images/icon-card.png" alt="">
                            <div>
                                <h2>Espaço de jogos</h2>
                                <p class="txt-padrao">Lorem ipsum dolor sit
                                    piscing sed nonmy</p>
                            </div>
                        </div>
                    </div>
                    <button>
                        <div>SAIBA MAIS</div>
                        <div id="barra2"></div>
                    </button>
                </div>
                <img id="foto-cama" src="../../assets/images/Background-2-cont.jpg" alt="">
            </div>
        </div>
    </div>

    <!-- container de acomodações -->

    <section>
        <div class="area-acomodacao">
            <div>
                <h1 id="titulo-acomod">Acomodações</h1>
            </div>
            <h2 id="titulo-back">ACOMODAÇÕES</h2>
            <div id="barra-abaixo"></div>
            <div class="lista-nav">
                <ul>
                    <li id="op1">TODOS</li>
                    <li class="barra-li">/</li>
                    <li>CASAL</li>
                    <li class="barra-li">/</li>
                    <li>SOLTEIRO</li>
                    <li class="barra-li">/</li>
                    <li>SUÍTE</li>
                </ul>
            </div>

            <div class="opcoes">
                <div class="opc1">
                    <img id="imgcasal01" src="../../assets/images/casal01.png" alt="">
                    <div id="quadro-back1"></div>
                    <h1>Casal 01</h1>
                    <p class="ppreco">R$ 299,00/NOITE</p>
                    <div class="caract">
                        <div class="tam-num">
                            <div class="flexicons">
                                <img src="../../assets/images/setasicon.png" alt="">
                                <p><span>tamanho:</span> 30m2</p>
                            </div>

                            <div class="flexicons">
                                <img src="../../assets/images/pessoaicon.png" alt="">
                                <p><span>Adultos:</span> 3</p>
                            </div>
                        </div>
                        <button>SAIBA MAIS</button>
                    </div>
                </div>

                <div class="opc2">
                    <img id="imgsolteiro01" src="../../assets/images/solteiro01.png" alt="">
                    <div id="quadro-back2"></div>
                    <h1>Solteiro 01</h1>
                    <p class="ppreco">R$ 199,00/NOITE</p>
                    <div class="caract">
                        <div class="tam-num">
                            <div class="flexicons">
                                <img src="../../assets/images/setasicon.png" alt="">
                                <p><span>tamanho:</span> 30m2</p>
                            </div>

                            <div class="flexicons">
                                <img src="../../assets/images/pessoaicon.png" alt="">
                                <p><span>Adultos:</span> 3</p>
                            </div>
                        </div>
                        <button>SAIBA MAIS</button>
                    </div>
                </div>

                <div class="opc3">
                    <img id="imgcasal02" src="../../assets/images/casal02.png" alt="">
                    <div id="quadro-back3"></div>
                    <h1>Casal 02</h1>
                    <p class="ppreco">R$ 299,00/NOITE</p>
                    <div class="caract">
                        <div class="tam-num">
                            <div class="flexicons">
                                <img src="../../assets/images/setasicon.png" alt="">
                                <p><span>tamanho:</span> 30m2</p>
                            </div>

                            <div class="flexicons">
                                <img src="../../assets/images/pessoaicon.png" alt="">
                                <p><span>Adultos:</span> 3</p>
                            </div>
                        </div>
                        <button>SAIBA MAIS</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="tamfoot">
            <div class="psuperior">
                <div id="sup1">
                    <h1>newsletter</h1>
                    <p>Never Miss Anything From Construx By Signing Up To Our Newsletter.</p>
                </div>

                <div id="sup2">
                    <div class="email-container">
                        <input id="inputemail" type="text" value="" placeholder="DIGITE SEU EMAIL">
                        <button id="botao">ENVIAR</button>
                    </div>
                    <div class="error-message">Email inválido</div>
                </div>

            </div>
            <div id="barrameio"></div>

            <div class="pinferior">
                <div class="padrao268">
                    <img id="logofoot" src="/projeto-final-pot/assets/images/logo.png" alt="">
                    <p>Today we can tell you, thanks to your
                        passion, hard work creativity, and
                        expertise, you delivered us the most
                        beautiful house great looks.</p>
                    <div class="iconesfoot">
                        <img src="/projeto-final-pot/assets/images/icface.png" alt="">
                        <img src="/projeto-final-pot/assets/images/icwi.png" alt="">
                        <img src="/projeto-final-pot/assets/images/icin.png" alt="">
                        <img src="/projeto-final-pot/assets/images/icinst.png" alt="">
                        <img src="/projeto-final-pot/assets/images/icg.png" alt="">
                    </div>
                </div>
                <div id="links" class="padrao268">
                    <h1 id="h1links">LINKS</h1>
                    <ul>
                        <li>ABOUT</li>
                        <li>GALLERY</li>
                        <li>BLOG</li>
                        <li>PORTFOLIO</li>
                        <li>CONTACT US</li>
                        <li>FAQ</li>
                    </ul>
                </div>
                <div id="acomods" class="padrao268">
                    <h1>ACOMODAÇÕES</h1>
                    <ul>
                        <li>CLASSIC</li>
                        <li>SUPERIOR</li>
                        <li>DELUX</li>
                        <li>MASTER</li>
                        <li>LUXURY</li>
                        <li>BANQUET HALLS</li>
                </div>
                <div id="fale-conosco" class="padrao268">
                    <h1>FALE CONOSCO</h1>
                    <div class="ajustmarg">
                        <img id="icmap" src="/projeto-final-pot/assets/images/icmap.png" alt="">
                        <p>92 Princess Road, parkvenue,Greater
                            London, NW18JR, United Kingdom</p>
                    </div>
                    <div class="ajustmarg">
                        <img src="/projeto-final-pot/assets/images/iccart.png" alt="">
                        <p>sharandemo@gmail.com</p>
                    </div>
                    <div class="ajustmarg">
                        <img src="/projeto-final-pot/assets/images/ictel.png" alt="">
                        <p>(+0091) 912-3456-073</p>
                    </div>
                    <div class="ajustmarg">
                        <img src="/projeto-final-pot/assets/images/icfax.png" alt="">
                        <p>(+0091) 912-3456-084</p>
                    </div>
                </div>
            </div>
        </div>


    </footer>
    <div class="cr">
        <p>© 2024 Your Company. Designed By Teste.</p>
    </div>

    <script src="/projeto-final-pot/assets/js/indexscript.js"></script>

</body>

</html>