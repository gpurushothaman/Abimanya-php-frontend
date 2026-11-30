async function generateQuotation() {
  try {
    const container = document.getElementById("container");
    const overlays = document.querySelectorAll(
      ".logo-top-right, .logo-bottom-right, .floating-ui, .up-arrow"
    );
    overlays.forEach((el) => (el.style.display = "none"));
    let estId =
      "EST-" +
      new Date().getFullYear() +
      "-" +
      Math.floor(Math.random() * 10000)
        .toString()
        .padStart(4, "0");

    let doorLoc = $("#door-locations option:selected").text() || "Not Selected";
    if (doorLoc.includes("Select")) doorLoc = "Not Selected";
    let thicknessVal = $("#door-thickness").val() || "DT_32";
    let thicknessLabel = $("#door-thickness option:selected").text() || "32mm";

    let h = $("#WallHeightSlider").val() || 1800;
    let w = $("#WallWidthSlider").val() || 850;
    let t = $("#WallThicknessSlider").val() || 140;
    let orientation = $("#door-orientation option:selected").text();
    let threshold = $("#door-threshold option:selected").text();
    let jambLoc = $("#jamb-location option:selected").text();
    let archFront = $("#door-frontArchitrave option:selected").text();
    let archBack = $("#door-backArchitrave option:selected").text();



    
    const data = {
      estimateId: estId,
      doorConfig: {
        left: [
          { key: "Door Location", value: doorLoc },
          { key: "Door Design", value: selectedDoorDesign },
          { key: "Door Sub Design", value: selectedDoorSubDesign },
          { key: "Door Model", value: selectedDoorModelType },
          { key: "Door Shade", value: selectedDoorShadeType },
          { key: "Door Orientation", value: orientation },
          { key: "Wall Size (HxWxT)", value: `${h} x ${w} x ${t} mm` },
        ],
        right: [
          { key: "Frame Included", value: selectedDoorFrame },
          { key: "Frame Type", value: selectedDoorFrameType },
          { key: "Frame Option", value: selectedDoorFrameTypeOption },
          { key: "Threshold", value: threshold },
          { key: "Jamb Location", value: jambLoc },
          { key: "Architrave - Front", value: archFront },
          { key: "Architrave - Back", value: archBack },
          { key: "Door Thickness", value: thicknessLabel },
          { key: "Quantity", value: "1" },

        ],
      },
      breakdown: [],
    };

                                     ////////////////////////////////////////////////
                                     /////// Calulucate sizes -THIYAGUU /////////////
                                     ////////////////////////////////////////////////

    let frameSectionText = $("#door-frameSection option:selected").text();
    let S = getFrameThickness(frameSectionText);
    let hasThreshold = threshold.toLowerCase().includes("yes");

    let finishedHeight = calculateFinishedHeight(h, S, hasThreshold);
    let finishedWidth = calculateFinishedWidth(w, S, hasThreshold);
    let effectiveSFT = calculateDoorSFT(finishedHeight, finishedWidth);

    data.doorConfig.left.push({
      key: "Finished Door Height",
      value: (isNaN(finishedHeight) ? 0 : finishedHeight.toFixed(0)) + " mm",
    });
    data.doorConfig.left.push({
      key: "Finished Door Width",
      value: (isNaN(finishedWidth) ? 0 : finishedWidth.toFixed(0)) + " mm",
    });
    let ratePerSft = 0;
    try {
      const designRates = COSTING?.door?.[selectedDoorDesign];
      if (designRates) {
        const subRate =
          designRates?.[selectedDoorSubDesign]?.[thicknessVal]?.cost;
        if (subRate !== undefined && subRate !== null) {
          ratePerSft = subRate;
        }
      }
    } catch (e) {
      ratePerSft = 0;
    }
    let totalDoorCost = calculateDoorCost(effectiveSFT, ratePerSft) || 0;
    let idCounter = 1;
    let isDoorCostMissing = ratePerSft === 0;
    let doorShutterRFTDisplay = calculateDoorShutterRFTDisplay(finishedHeight,finishedWidth);
data.breakdown.push({
  id: idCounter++,
  desc:
    "Door Shutter " +
    (isDoorCostMissing
      ? "<span class='badge bg-warning text-dark'>Price Not Configured</span>"
      : ""),
  rft: doorShutterRFTDisplay.toLocaleString("en-IN") + " mm",
  qty: isNaN(effectiveSFT) ? 0 : effectiveSFT.toFixed(5),
  unit: "SFT",
  rate: ratePerSft,
  amount: totalDoorCost,
});


                                           /////////////////////////////////////////////
                                           //// Wooden Frame Generation -THIYAGUUU /////
                                           /////////////////////////////////////////////
    
if (selectedDoorFrame !== "no") {

  // Existing RFT calculation — do not change
  let frameRFT = calculateFrameRFT(h, w, hasThreshold);

  // New display-only raw RFT calculation in mm
  let frameRFTDisplay = hasThreshold
    ? (2 * Number(h)) + (2 * Number(w))
    : (2 * Number(h)) + Number(w);

  let frameTypeStr = $("#door-frameType option:selected").text();
  let frameRate = getFrameRate(frameTypeStr, frameSectionText);
  let frameCost = frameRFT * frameRate;

  data.breakdown.push({
    id: idCounter++,
    desc:
      "Wooden Frame " +
      (frameRate === 0
        ? "<span class='badge bg-warning text-dark'>Price Not Configured</span>"
        : ""),

    // New RFT column value
    rft: frameRFTDisplay.toFixed(0) + " mm",

    // Existing quantity, rate and amount unchanged
    qty: isNaN(frameRFT) ? 0 : frameRFT.toFixed(5),
    unit: "RFT",
    rate: frameRate,
    amount: frameCost,
  });
}
                                         

                                           ///////////////////////////////////////////////////
                                           //// Architrave Options Generation -THIYAGUUU /////
                                           ///////////////////////////////////////////////////

if (archFront && !archFront.includes("Select")) {
  // Existing calculation in RFT
  let archFrontRFT = calculateArchitraveRFT(h, w, archFront);

  // Raw MM value for RFT display column
  let archFrontRFTDisplay = archFrontRFT * 304.8;

  let archFrontRate = getArchitraveRate("front", archFront);
  let archFrontCost = archFrontRFT * archFrontRate;

  data.breakdown.push({
    id: idCounter++,
    desc:
      "Architrave Front (" +
      archFront +
      ") " +
      (archFrontRate === 0
        ? "<span class='badge bg-warning text-dark'>Price Not Configured</span>"
        : ""),
    rft: archFrontRFTDisplay.toFixed(0) + " mm",
    qty: isNaN(archFrontRFT) ? 0 : archFrontRFT.toFixed(5),
    unit: "RFT",
    rate: archFrontRate,
    amount: archFrontCost,
  });
}

   if (archBack && !archBack.includes("Select")) {
  // Existing calculation in RFT
  let archBackRFT = calculateArchitraveRFT(h, w, archBack);

  // Raw MM value for RFT display column
  let archBackRFTDisplay = archBackRFT * 304.8;

  let archBackRate = getArchitraveRate("back", archBack);
  let archBackCost = archBackRFT * archBackRate;

  data.breakdown.push({
    id: idCounter++,
    desc:
      "Architrave Back (" +
      archBack +
      ") " +
      (archBackRate === 0
        ? "<span class='badge bg-warning text-dark'>Price Not Configured</span>"
        : ""),
    rft: archBackRFTDisplay.toFixed(0) + " mm",
    qty: isNaN(archBackRFT) ? 0 : archBackRFT.toFixed(5),
    unit: "RFT",
    rate: archBackRate,
    amount: archBackCost,
  });
}

  
                            //     THIYAGU   -------------->>>>>>>>> NEW DYNAMIC JAMB CALCULATION 


let jambSelected = $("#jamb-location option:selected").val();
if (jambSelected && jambSelected !== "Select Location") {
  let jambLocText = $("#jamb-location option:selected").text();
  let jambRFT = calculateJambRFT(t, frameSectionText);
  let jambRFTDisplay = jambRFT;
  let jambRate = getJambRate(jambLocText, jambRFT);
  let jambCost = jambRFT * jambRate;

  data.breakdown.push({
    id: idCounter++,
    desc:
      "Jamb (" +
      jambLocText +
      ") " +
      (jambRate === 0
        ? "<span class='badge bg-warning text-dark'>Price Not Configured</span>"
        : ""),
    rft: jambRFTDisplay.toFixed(0) + " mm",
    qty: Number.isFinite(jambRFT) ? jambRFT.toFixed(5) : 0,
    unit: "RFT",
    rate: jambRate,
    amount: jambCost,
  });
}









    // Calculate initial subtotals
    let subtotalA = 0;
    data.breakdown.forEach((item) => (subtotalA += item.amount));

    let transport = 1500;
    let marginPerc = 10;
    let marginAmt = Math.round(subtotalA * (marginPerc / 100));
    let subtotalB = subtotalA + transport + marginAmt;
    let gstPerc = 18;
    let gstAmt = Math.round(subtotalB * (gstPerc / 100));
    let grandTotal = subtotalB + gstAmt;

    data.commercial = {
      subtotalA,
      transport,
      marginAmt,
      subtotalB,
      gstAmt,
      grandTotal,
    };

    // Show Quotation Container
    const quoteOverlay = document.getElementById("quotation-overlay");
    if (quoteOverlay) {
      quoteOverlay.classList.remove("hidden");
      // Populate Data dynamically
      populateQuotation(data);
    }
  } catch (err) {
    console.error("Error loading quotation data:", err);
    alert("Failed to load quotation data. Please check console.");
  }
}

