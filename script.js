const pagina = window.location.pathname.split("/").pop();

if (
    pagina === "index.php" ||
    pagina === "historial.php" ||
    pagina === ""
) {
    setInterval(function () {
        if (!document.hidden) {
            window.location.reload();
        }
    }, 3000);
}