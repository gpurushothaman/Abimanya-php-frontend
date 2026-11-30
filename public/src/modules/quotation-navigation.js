//   THIYAGU INJECTED NEW CODE FOR (download,closetag)  ---->

// (  Quatation tag  ---> come to the customize options )  ------>
document.getElementById("quotation-close-btn").onclick = function () {
  
  document.getElementById("quotation-overlay").style.display = "none";

  const overlays = document.querySelectorAll(
    ".logo-top-right, .logo-bottom-right, .floating-ui, .up-arrow"
  );
  overlays.forEach((el) => (el.style.display = "block"));
};

// Download options for user ---->
