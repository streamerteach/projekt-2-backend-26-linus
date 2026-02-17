<header>
    <img src="../gallery/img/Logo.svg" alt="A" width=100px>
    <svg viewBox="0 0 100 18">
            <text x="3" y="13">ARCADIA</text>
        </svg>
    <nav>
        <ul>
            <a href="../home/">
                <li>Hem</li>
            </a>
            <?php
                if(!empty($_SESSION["userName"])&&$_SESSION["userName"]!="Guest"){
                    print(' <a href="../profile">
                                <li>Profil</li>
                            </a>');
                }else{
                    print(' <a href="../logIn">
                                <li>Logga In</li>
                            </a>');
                }
            ?>
            
        </ul>
    </nav>
</header>