document.getElementById("formCalc").addEventListener("submit", function(e) {
    e.preventDefault(); // evita recarga

    let formData = new FormData(this);

    fetch("P6.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById("resultado").innerHTML = 
            "<h3>Resultado: " + data + "</h3>";
    })
    .catch(error => {
        console.error(error);
    });
});