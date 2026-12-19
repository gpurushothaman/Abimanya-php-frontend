  async function generateQuotation() {
    try {
      // Fetch data from the updated JSON
      const response = await fetch("../model_setting.json");
      const data = await response.json();

      // Hide existing main UI
      const mainUI = document.getElementById("main-ui");
      if (mainUI) {
        mainUI.classList.add("hidden");
      }

      // Show Quotation Container
      const quoteContainer = document.getElementById("quotation-container");
      if (quoteContainer) {
        quoteContainer.classList.remove("hidden");

        // Populate Data dynamically
        populateQuotation(data);
      }
    } catch (err) {
      console.error("Error loading quotation data:", err);
      alert("Failed to load quotation data. Please check console.");
    }
  }

  function populateQuotation(data) {
    // Populate Meta Data
    document.getElementById("q-estimate-id").textContent = data.estimateId;
    document.getElementById("q-date").textContent = data.meta.date;
    document.getElementById("q-validity").textContent = data.meta.validity;
    document.getElementById("q-exec").textContent = data.meta.executive;
    document.getElementById("q-cust-name").textContent =
      data.meta.customer.name;
    document.getElementById("q-project").textContent =
      data.meta.customer.project;
    document.getElementById("q-contact").textContent =
      data.meta.customer.contact;
    document.getElementById("q-billing").textContent =
      data.meta.customer.billing;
    document.getElementById("q-shipping").textContent =
      data.meta.customer.shipping;

    // Populate Door Config (2 column layout parsing)
    const configTbody = document.getElementById("config-tbody");
    configTbody.innerHTML = "";
    const maxLen = Math.max(
      data.doorConfig.left.length,
      data.doorConfig.right.length
    );

    for (let i = 0; i < maxLen; i++) {
      const l = data.doorConfig.left[i] || { key: "", value: "" };
      const r = data.doorConfig.right[i] || { key: "", value: "" };

      const tr = document.createElement("tr");
      tr.innerHTML = `
            <td class="config-key">${l.key}</td><td class="config-val">${l.value}</td>
            <td class="config-key">${r.key}</td><td class="config-val">${r.value}</td>
        `;
      configTbody.appendChild(tr);
    }

    // Populate Breakdown Items Table
    const itemsTbody = document.getElementById("items-tbody");
    itemsTbody.innerHTML = "";
    data.breakdown.forEach((item) => {
      const tr = document.createElement("tr");
      tr.innerHTML = `
            <td style="text-align: center;">${item.id}</td>
            <td>${item.desc}</td>
            <td style="text-align: center;">${item.qty}</td>
     
            <td class="text-right">${item.amount.toLocaleString()}</td>
        `;
      itemsTbody.appendChild(tr);
    });

    // Set Subtotals and Commercial Data
    document.getElementById("subtotal-a").textContent =
      data.commercial.subtotalA.toLocaleString();

    document.getElementById("comm-sub-a").textContent =
      "₹ " + data.commercial.subtotalA.toLocaleString();
    document.getElementById("comm-trans").textContent =
      "₹ " + data.commercial.transport.toLocaleString();
    document.getElementById("comm-margin").textContent =
      "₹ " + data.commercial.marginAmt.toLocaleString();
    document.getElementById("comm-sub-b").textContent =
      "₹ " + data.commercial.subtotalB.toLocaleString();
    document.getElementById("comm-gst").textContent =
      "₹ " + data.commercial.gstAmt.toLocaleString();
    document.getElementById("comm-grand").textContent =
      "₹ " + data.commercial.grandTotal.toLocaleString();
  }




//Edit option code
function waitForLoader($loaderDiv) {
  return new Promise((resolve) => {
      const checkLoader = setInterval(() => {
          if ($loaderDiv.css("display") === "none") {
              clearInterval(checkLoader);
              resolve();
          }
      }, 1000);
  });
}

async function setDropdownValue(id, value, $loaderDiv) {

  console.log("id---track:",id);
 
  const dropdown = document.getElementById(id);

  if (!dropdown || !value) return;

  // Wait until options are loaded
  await waitForLoader($loaderDiv);

  if(id === "door-frames")
  {
    let optionIndex = Array.from(dropdown.options).findIndex(
      option => option.text === value
    );
    if (optionIndex) {
      dropdown.selectedIndex = optionIndex;           
    }else{
      dropdown.selectedIndex = 0;
    } 
  }else if(id === "WallHeightSlider" || id === "WallWidthSlider" || id === "WallThicknessSlider"){
   
    if(id === "WallHeightSlider"){
      $("#wallHeightValue").text(value);
    }else if(id === "WallWidthSlider"){
      $("#wallWidthValue").text(value);
    }else if(id === "WallThicknessSlider"){
      $("#wallThicknessValue").text(value);
    }
   
  }else{
    const optionExists = Array.from(dropdown.options).some(
        option => option.value === value
    );

    dropdown.value = optionExists ? value : dropdown.options[1]?.value; 
  }

  if(id === "WallHeightSlider" || id === "WallWidthSlider" || id === "WallThicknessSlider"){
    dropdown.value = value;
    // Trigger slider change event
    dropdown.dispatchEvent(
        new Event("input", { bubbles: true })
    );
  }else{
    // Trigger dropdown change event
    dropdown.dispatchEvent(
        new Event("change", { bubbles: true })
    );
  }

  // Wait for change event AJAX/loading to finish
  await waitForLoader($loaderDiv);
}

async function executeEdit() {

      if (!toolEditId || !editCartData?.description) return; 

      try {

      const EDIT_DATA = JSON.parse(editCartData.description);
    
      await setDropdownValue(
        'WallHeightSlider',
        EDIT_DATA?.wall?.height,
        $loaderDiv
      );

      await setDropdownValue(
        'WallWidthSlider',
        EDIT_DATA?.wall?.width,
        $loaderDiv
      );

      await setDropdownValue(
        'WallThicknessSlider',
        EDIT_DATA?.wall?.thickness,
        $loaderDiv
      );

      await setDropdownValue(
        'jamb-location',
        EDIT_DATA?.jamb?.location?.value,
        $loaderDiv
      );

      await setDropdownValue(
          'door-locations',
          EDIT_DATA?.door?.location?.value,
          $loaderDiv
      );

      await setDropdownValue(
          'door-design',
          EDIT_DATA?.door?.design?.value,
          $loaderDiv
      );

      await setDropdownValue(
          'door-subdesign',
          EDIT_DATA?.door?.subDesign?.value,
          $loaderDiv
      );

      await setDropdownValue(
          'door-models',
          EDIT_DATA?.door?.models?.value,
          $loaderDiv
      );

      await setDropdownValue(
          'door-shades',
          EDIT_DATA?.door?.shades?.value,
           $loaderDiv
      );

      await setDropdownValue(
        'door-frames',
        EDIT_DATA?.frame?.frame?.name,
        $loaderDiv
      );

      await setDropdownValue(
        'door-frameType',
        EDIT_DATA?.frame?.type?.value,
        $loaderDiv
      );

      await setDropdownValue(
        'door-frameTypeOptions',
        EDIT_DATA?.frame?.typeOption?.value,
        $loaderDiv
      );

      await setDropdownValue(
        'door-frameSection',
        EDIT_DATA?.frame?.section?.value,
        $loaderDiv
      );

      await setDropdownValue(
        'door-withframe',
        EDIT_DATA?.frame?.doorWithFrame?.value,
        $loaderDiv
      );

      await setDropdownValue(
          'door-threshold',
          EDIT_DATA?.door?.threshold?.value,
          $loaderDiv
      );

      await setDropdownValue(
          'door-orientation',
          EDIT_DATA?.door?.orientation?.value,
          $loaderDiv
      );

      await setDropdownValue(
        'door-frontArchitrave',
        EDIT_DATA?.architrave?.front?.value,
        $loaderDiv
      );

      await setDropdownValue(
        'door-backArchitrave',
        EDIT_DATA?.architrave?.back?.value,
        $loaderDiv
      );

      await setDropdownValue(
          'door-thickness',
          EDIT_DATA?.door?.thickness?.value,
          $loaderDiv
      );

      if(EDIT_DATA.frame.frame.name !== "No"){   
          $("#doorOnly").trigger("click");    
      }


      console.log("All dropdowns completed");
    } catch (error) {

      console.error("Error during customization:", error);

    } finally {

      // CUSTOMIZATION 2: CLOSE LOADER LAST
      $loaderDiv.css("display", "none");
      $("#loader1").css("display", "none");    
    }
}

if(toolEditId){ 
    // CUSTOMIZATION 1: OPEN LOADER FIRST
    $loaderDiv.css("display", "flex");
    $("#loader1").css("display", "flex");
    executeEdit();
}

});

container = document.getElementById("container");

renderer = new THREE.WebGLRenderer({
  antialias: true,
  alpha: true,
  powerPreference: "high-performance",
});

renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;

renderer.setPixelRatio(window.devicePixelRatio);
renderer.setSize(window.innerWidth, window.innerHeight);

renderer.outputColorSpace = THREE.SRGBColorSpace;

renderer.toneMapping = THREE.LinearToneMapping;


container.appendChild(renderer.domElement);

scene = new THREE.Scene();
scene.background = new THREE.Color(0xececec);

new RGBELoader().load("./test.hdr", (texture) => {
  texture.mapping = THREE.EquirectangularReflectionMapping;

  scene.environment = texture;

  // Controls overall HDR reflection strength
  scene.environmentIntensity = 0.5;
});

scene.environmentRotation.set(0, THREE.MathUtils.degToRad(90), 0);

camera = new THREE.PerspectiveCamera(
  35,
  window.innerWidth / window.innerHeight,
  0.1,
  20000
);
camera.position.set(0, 0, 5);
controls = new OrbitControls(camera, renderer.domElement);
controls.enablePan = true;
controls.enableZoom = true;
controls.enableDamping = true;
controls.target.set(0, 0, 0);
controls.update();


// ==================================================
// KEY LIGHT
// ==================================================

const keyLight = new THREE.DirectionalLight(0xffffff, 5);

keyLight.position.set(4, 7, 5);

// ==================================================
// SHADOW
// ==================================================

// keyLight.castShadow =
//   true;

// ==================================================
// SHADOW MAP
// ==================================================

keyLight.shadow.mapSize.width = 4096;

keyLight.shadow.mapSize.height = 4096;

// ==================================================
// SHADOW CAMERA
// ==================================================

keyLight.shadow.camera.near = 0.5;

keyLight.shadow.camera.far = 20;

keyLight.shadow.camera.left = -6;

keyLight.shadow.camera.right = 6;

keyLight.shadow.camera.top = 6;

keyLight.shadow.camera.bottom = -6;

// ==================================================
// SHADOW BIAS
// ==================================================

keyLight.shadow.bias = -0.00005;

keyLight.shadow.normalBias = 0.035;

// ==================================================
// SOFT SHADOW
// ==================================================

keyLight.shadow.radius = 3;

if ("blurSamples" in keyLight.shadow) {
  keyLight.shadow.blurSamples = 8;
}

scene.add(keyLight);

// ==================================================
// FRONT FILL
// ==================================================

const frontLight = new THREE.DirectionalLight(0xffffff, 1);

frontLight.position.set(-4, 4, 8);

frontLight.castShadow = false;

scene.add(frontLight);

// ==================================================
// BACK FILL
// ==================================================

const backLight = new THREE.DirectionalLight(0xffffff, 3);

backLight.position.set(4, 4, -8);

backLight.castShadow = false;

scene.add(backLight);

// ==================================================
// SIDE FILL
// ==================================================

const sideLight = new THREE.DirectionalLight(0xffffff, 1);

sideLight.position.set(-6, 4, -3);

sideLight.castShadow = false;

scene.add(sideLight);

// ==================================================
// TOP FILL
// ==================================================

const topLight = new THREE.DirectionalLight(0xffffff, 1);

topLight.position.set(0, 12, 0);

topLight.castShadow = false;

scene.add(topLight);



