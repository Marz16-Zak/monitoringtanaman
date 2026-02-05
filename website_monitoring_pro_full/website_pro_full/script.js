document.addEventListener("DOMContentLoaded", function () {

    /* =========================================
       PROFIL TANAMAN
    ========================================= */

    const tanaman = document.getElementById("tanaman");
    const gambar = document.getElementById("gambarTanaman");
    const ket = document.getElementById("keteranganTanaman");

    if (!tanaman || !gambar || !ket) return;

    tanaman.addEventListener("change", function () {
        const v = this.value;

        // reset tampilan
        gambar.style.display = "none";
        gambar.src = "";
        ket.innerHTML = "";

        /* HANJUANG */
        if (v === "hanjuang") {
            gambar.src = "images/hanjuang.jpg";
            gambar.style.display = "block";
            ket.innerHTML = `
                <b>Hanjuang (Andong)</b><br><br>
                Hanjuang (<i>Cordyline fruticosa</i>) adalah tanaman hias perdu dari
                keluarga <i>Asparagaceae</i> dengan daun merah keunguan.
                Tanaman ini tahan panas, mudah dirawat, dan sering dimanfaatkan
                sebagai tanaman hias serta obat tradisional.
            `;
        }

        /* ZINNIA */
        else if (v === "zinnia") {
            gambar.src = "images/zinnia.jpg";
            gambar.style.display = "block";
            ket.innerHTML = `
                <b>Bunga Zinnia</b><br><br>
                Zinnia (<i>Zinnia elegans</i>) merupakan tanaman hias berbunga cerah
                asal Meksiko, tahan kering, dan banyak digunakan sebagai tanaman
                taman maupun pot hias.
            `;
        }

        /* AGLAONEMA MERAH */
        else if (v === "aglaonema") {
            gambar.src = "images/aglaonemamerah.jpg";
            gambar.style.display = "block";
            ket.innerHTML = `
                <b>Aglaonema Merah (Red Aglaonema)</b><br><br>
                Aglaonema Merah adalah tanaman hias populer dengan daun dominan merah,
                sering merupakan hasil hibrida <i>Aglaonema rotundum</i>.
                Warna merah pada daun berasal dari pigmen <i>anthocyanin</i>.
                <br><br>
                Tanaman ini menyukai tempat teduh, media tanam lembap, dan dikenal
                efektif sebagai penyaring udara dalam ruangan.
                <br><br>
                <b>Jenis populer:</b> Suksom, Red Kochin, Pride of Sumatra.
            `;
        }

        /* LIDAH MERTUA */
        else if (v === "lidah_mertua") {
            gambar.src = "images/lidahmertua.jpg";
            gambar.style.display = "block";
            ket.innerHTML = `
                <b>Lidah Mertua (Sansevieria / Dracaena trifasciata)</b><br><br>
                Lidah Mertua merupakan tanaman hias yang sangat tangguh dengan daun
                keras dan tegak meruncing. Tanaman ini sangat efektif sebagai
                pembersih udara alami karena menyerap polutan, karbon dioksida,
                dan radiasi elektronik.
                <br><br>
                Mudah dirawat, toleran terhadap kondisi minim cahaya, serta dipercaya
                membawa keberuntungan menurut feng shui.
            `;
        }
    });

});


    /* =================================================
       PRAKIRAAN CUACA BMKG (LOCALHOST)
    ================================================= */

    fetch("api/cuaca_bmkg.php")
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error("BMKG:", data.error);
                return;
            }

            document.getElementById("cuaca").innerText = data.kondisi;
            document.getElementById("suhuCuaca").innerText = data.suhu;
            document.getElementById("kelembabanCuaca").innerText = data.kelembaban;
            document.getElementById("angin").innerText = data.angin;
            document.getElementById("waktuCuaca").innerText = data.waktu;
        })
        .catch(error => {
            console.error("Gagal mengambil data cuaca:", error);
        });

;

/* =================================================
   KONTROL RELAY DARI WEBSITE
   - Relay 1 : Penyiraman (BOLEH dikontrol web)
   - Relay 2 : Pemupukan (DIKONTROL OTOMATIS ESP)
================================================= */

function relayControl(relay, state) {

    // Cegah kontrol relay pemupukan dari website
    if (relay === "relay2") {
        alert("Relay pemupukan dikontrol otomatis oleh sistem (ESP8266).");
        return;
    }

    fetch("api/relay_command.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `relay=${relay}&state=${state}`
    })
    .then(() => {
        console.log(`Perintah dikirim: ${relay} -> ${state}`);
    })
    .catch(err => {
        console.error("Gagal mengirim perintah relay:", err);
    });
}
