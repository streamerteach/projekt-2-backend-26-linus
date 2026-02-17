<?php

function visaKakSamtycke() {
    // Om användaren redan gjort ett val, gör inget
    if (!empty($_COOKIE['icke_funktionella_kakor'])) {
        return;
    }

    // Hantera formulärval
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['kak_val'])) {
        $godkand = $_POST['kak_val'];

        setcookie('icke_funktionella_kakor', $godkand, time() + 86400, '/');
        if(empty($_COOKIE['first-visit'])){
            setcookie("first-visit",date("l, F j, H:i"),time()+86400 * 365 * 4,"/");
        }

        // Ladda om sidan så bannern försvinner
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }

    // Visa formulär
    print( '
    <div style="
    position: absolute;
    width: 100%;
    height: 110%;
    top: 0;
    left: 0;
    background-color: rgba(0, 0, 0, 0.65);

    display: flex;
    justify-content: center;
    align-items: center
    ">
        <div style="
        background-color: var(--black);
        color: var(--white);
        min-width: 70%;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        ">
            <p>
                Godkänner du användningen av icke funktionella kakor?
            </p>
            <form method="post" style="display:inline;">
                <button name="kak_val" value="ja">Ja, jag godkänner</button>
                <button name="kak_val" value="nej">Nej, tack</button>
            </form>
        </div>
    </div>
    ');

}
