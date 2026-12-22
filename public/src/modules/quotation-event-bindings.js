// 1. Bind to the REAL green submit button in the sidebar
const submitBtn = document.getElementById("submitdata");
if (submitBtn) {
  submitBtn.addEventListener("click", function (e) {
    e.preventDefault();

    //Door customization validation
    if (!customized_door_data?.door?.location?.value) {
      //Door location validation
      if (!$("#collapseOne").hasClass("show")) {
        $("#collapseOne").collapse("show");
      }
      if (!$("#DoorlocationCollapse").hasClass("show")) {
        $("#DoorlocationCollapse").collapse("show");
      }
      $("#door-locations").addClass("invalid-input");
      
      return;
    } else if (!customized_door_data?.door?.design?.value) {
      //Door design validation
      if (!$("#DoorDesignCollapse").hasClass("show")) {
        $("#DoorDesignCollapse").collapse("show");
      }
      $("#door-design").addClass("invalid-input");

      return;
    } else if (!customized_door_data?.door?.subDesign?.value) {
      //Door design validation
      if (!$("#DoorDesignCollapse").hasClass("show")) {
        $("#DoorDesignCollapse").collapse("show");
      }
      $("#door-subdesign").addClass("invalid-input");

      return;
    } else if (!customized_door_data?.frame?.type?.value) {
      if(selectedDoorFrameText !== "No"){
        //Door door frame type option validation
        if (!$("#DoorframeCollapse").hasClass("show")) {
          $("#DoorframeCollapse").collapse("show");
        }
        $("#door-frameType").addClass("invalid-input");

        return;
      }
    } else if (!customized_door_data?.frame?.typeOption?.value) {
      if(selectedDoorFrameText !== "No"){
      //Door door frame type option validation
      if (!$("#DoorframeCollapse").hasClass("show")) {
        $("#DoorframeCollapse").collapse("show");
      }
      $("#door-frameTypeOptions").addClass("invalid-input");

      return;
      }
    } else if (!customized_door_data?.frame?.doorWithFrame?.value) {
      if(selectedDoorFrameText !== "No"){
      //Door door with frame validation
      if (!$("#DoorframeCollapse").hasClass("show")) {
        $("#DoorframeCollapse").collapse("show");
      }
      $("#door-withframe").addClass("invalid-input");

      return;
      }
    } else if (!customized_door_data?.door?.thickness?.value) {
      if(selectedDoorFrameText !== "No"){
      //Door door thickness option validation
      if (!$("#thicknessCollapse").hasClass("show")) {
        $("#thicknessCollapse").collapse("show");
      }
      $("#door-thickness").addClass("invalid-input");

      return;
      }
    } 

    if (
      ["flute", "plantina"]?.indexOf(
        customized_door_data?.door?.subDesign?.value
      ) !== -1
    ) {
      //Value and name store to data
      customized_door_data.door.shades.name = "";
      customized_door_data.door.shades.value = "";
    }

    console.log("submit data:=",customized_door_data)

    // Door customized data
    // 2. Close the Bootstrap sidebar (offcanvas) smoothly when submitted
    const specPanelEl = document.getElementById("specPanel");
    if (specPanelEl && typeof bootstrap !== "undefined") {
      const bsOffcanvas = bootstrap.Offcanvas.getInstance(specPanelEl);
      if (bsOffcanvas) {
        bsOffcanvas.hide();
      }
    }

    document.getElementById("quotation-overlay").style.display = "flex";

    generateQuotation();
  });
}

// Bind live calculations if the quotation overlay is already visible
const inputsToWatch = [
  "#WallHeightSlider",
  "#WallWidthSlider",
  "#door-threshold",
  "#door-frameSection",
  "#door-thickness",
  "#door-design",
  "#door-subdesign",
  "#door-frameType",
  "#door-frontArchitrave",
  "#door-backArchitrave",
  "#jamb-location",
];
$(inputsToWatch.join(", ")).on("change input", function () {
  if (!$("#quotation-overlay").hasClass("hidden")) {
    generateQuotation();
  }
});
