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




// //Edit option code
// if(toolEditId){ 
//   //Cart edit data
//   if(editCartData?.description){   
   
//     const EDIT_DATA = JSON.parse(editCartData?.description) ?? null;
    
//     if(EDIT_DATA){
//       //Door-location
//       let doorLocationID = document.getElementById('door-locations');
//       let doorLocationValue = EDIT_DATA?.door?.location?.value; 
         
//       if (doorLocationID && doorLocationValue) { 
//           let optionExists = Array.from(doorLocationID.options).some(
//               option => option.value?.trim() === doorLocationValue?.trim()
//           );    
      
//           if (optionExists) {            
//             doorLocationID.value = doorLocationValue;            
//           }else{
//             doorLocationID.selectedIndex = 0;
//           }  
//           doorLocationID.dispatchEvent(
//             new Event('change', { bubbles: true })
//           );        
//       }

//       setTimeout(() => {
//       //Door-design
//       let doorDesignID = document.getElementById('door-design');
//       let doorDesignValue = EDIT_DATA?.door?.design?.value;      
//       if (doorDesignID && doorDesignValue) {      
//           let optionExists = Array.from(doorDesignID.options).some(
//               option => option.value === doorDesignValue
//           );    
      
//           if (optionExists) {
//             doorDesignID.value = doorDesignValue;           
//           }else{
//             doorDesignID.selectedIndex = 0;
//           }  
//           doorDesignID.dispatchEvent(
//             new Event('change', { bubbles: true })
//           );        
//       }
//     },2000);

//     setTimeout(() => {
//       //Door-SubDesign
//       let subdesignID = document.getElementById('door-subdesign');
//       let subdesignValue = EDIT_DATA?.door?.subDesign?.value;      
//       if (subdesignID && subdesignValue) {      
//           let optionExists = Array.from(subdesignID.options).some(
//               option => option.value === subdesignValue
//           );    
      
//           if (optionExists) {
//             subdesignID.value = subdesignValue;           
//           }else{
//             subdesignID.selectedIndex = 0;
//           }     
//           subdesignID.dispatchEvent(
//             new Event('change', { bubbles: true })
//           );      
//       }
//     },2000);

//     setTimeout(() => {
//       //Door-Models
//       let modelsID = document.getElementById('door-models');
//       let modelValue = EDIT_DATA?.door?.models?.value;      
//       if (modelsID && modelValue) {      
//           let optionExists = Array.from(modelsID.options).some(
//               option => option.value === modelValue
//           );    
      
//           if (optionExists) {
//               modelsID.value = modelValue;              
//           }else{
//             modelsID.selectedIndex = 0;
//           }     
//           modelsID.dispatchEvent(
//             new Event('change', { bubbles: true })
//           );    
//       }
//     },2000);


//     setTimeout(() => {

//       //Door-Shades
//       let shadesID = document.getElementById('door-shades');
//       let shadesValue = EDIT_DATA?.door?.shades?.value;      
//       if (shadesID && shadesValue) {      
//           let optionExists = Array.from(shadesID.options).some(
//               option => option.value === shadesValue
//           );    
      
//           if (optionExists) {
//             shadesID.value = shadesValue;            
//           }else{
//             shadesID.selectedIndex = 0;
//           }   
//           shadesID.dispatchEvent(
//             new Event('change', { bubbles: true })
//           );      
//       }

//     },2000);

    
//     setTimeout(() => {
//       //Door-Thickness
//       let thicknessID = document.getElementById('door-thickness');
//       let thicknessValue = EDIT_DATA?.door?.thickness?.value;      
//       if (thicknessID && thicknessValue) {      
//           let optionExists = Array.from(thicknessID.options).some(
//               option => option.value === thicknessValue
//           );    
      
//           if (optionExists) {
//             thicknessID.value = thicknessValue;            
//           }else{
//             thicknessID.selectedIndex = 0;
//           }   
//           thicknessID.dispatchEvent(
//             new Event('change', { bubbles: true })
//           );      
//       }
//     },2000);


//     setTimeout(() => {
//       //Door-Threshold
//       let thresholdID = document.getElementById('door-threshold');
//       let thresholdValue = EDIT_DATA?.door?.threshold?.value;      
//       if (thresholdID && thresholdValue) {      
//           let optionExists = Array.from(thresholdID.options).some(
//               option => option.value === thresholdValue
//           );    
      
//           if (optionExists) {
//             thresholdID.value = thresholdValue;            
//           }else{
//             thresholdID.selectedIndex = 0;
//           }   
//           thresholdID.dispatchEvent(
//             new Event('change', { bubbles: true })
//           );      
//       }
//     },2000);

//     setTimeout(() => {
//       //Door-Orientation
//       let orientationID = document.getElementById('door-orientation');
//       let orientationValue = EDIT_DATA?.door?.orientation?.value;      
//       if (orientationID && orientationValue) {      
//           let optionExists = Array.from(orientationID.options).some(
//               option => option.value === orientationValue
//           );    
      
//           if (optionExists) {
//             orientationID.value = orientationValue;            
//           }else{
//             orientationID.selectedIndex = 0;
//           }   
//           orientationID.dispatchEvent(
//             new Event('change', { bubbles: true })
//           );      
//       }
//     },2000);

//     setTimeout(() => {
//       //Frame
//       let frameID = document.getElementById('door-frames');
//       let frameName = EDIT_DATA?.frame?.frame?.name;    
//       if (frameID && frameName) {         
//           let optionIndex = Array.from(frameID.options).findIndex(
//             option => option.text === frameName
//           );

//           if (optionIndex) {
//             frameID.selectedIndex = optionIndex;           
//           }else{
//             frameID.selectedIndex = 0;
//           }   
//           frameID.dispatchEvent(
//             new Event('change', { bubbles: true })
//           );      
//       }
//     },2000);

//     setTimeout(() => {
//       //Frame Type
//       let frameTypeID = document.getElementById('door-frameType');
//       let frameTypeValue = EDIT_DATA?.frame?.type?.value;      
//       if (frameTypeID && frameTypeValue) {      
//           let optionExists = Array.from(frameTypeID.options).some(
//               option => option.value === frameTypeValue
//           );    
      
//           if (optionExists) {
//             frameTypeID.value = frameTypeValue;            
//           }else{
//             frameTypeID.selectedIndex = 0;
//           }   
//           frameTypeID.dispatchEvent(
//             new Event('change', { bubbles: true })
//           );      
//       }
//     },2000);

//     setTimeout(() => {
//       //Frame Type Option
//       let frameTypeOptID = document.getElementById('door-frameTypeOptions');
//       let frameTypeOptValue = EDIT_DATA?.frame?.typeOption?.value;      
//       if (frameTypeOptID && frameTypeOptValue) {      
//           let optionExists = Array.from(frameTypeOptID.options).some(
//               option => option.value === frameTypeOptValue
//           );    

//           if (optionExists) {
//             frameTypeOptID.value = frameTypeOptValue;            
//           }else{
//             frameTypeOptID.selectedIndex = 0;
//           }   
//           frameTypeOptID.dispatchEvent(
//             new Event('change', { bubbles: true })
//           );      
//       }
//     },2000);

//     setTimeout(() => {
//        //Frame Section
//        let frameSectionID = document.getElementById('door-frameSection');
//        let frameSectionValue = EDIT_DATA?.frame?.section?.value;      
//        if (frameSectionID && frameSectionValue) {      
//            let optionExists = Array.from(frameSectionID.options).some(
//                option => option.value === frameSectionValue
//            );    
 
//            if (optionExists) {
//             frameSectionID.value = frameSectionValue;            
//            }else{
//             frameSectionID.selectedIndex = 0;
//            }   
//            frameSectionID.dispatchEvent(
//              new Event('change', { bubbles: true })
//            );      
//        }
//       },2000);

//       setTimeout(() => {
//         //jamb location
//         let jambLocationID = document.getElementById('jamb-location');
//         let jambLocationValue = EDIT_DATA?.jamb?.location?.value;      
//         if (jambLocationID && jambLocationValue) {      
//             let optionExists = Array.from(jambLocationID.options).some(
//                 option => option.value === jambLocationValue
//             );    
  
//             if (optionExists) {
//               jambLocationID.value = jambLocationValue;            
//             }else{
//               jambLocationID.selectedIndex = 0;
//             }   
//             jambLocationID.dispatchEvent(
//               new Event('change', { bubbles: true })
//             );      
//         }
//       },2000);

//       setTimeout(() => {
//          //Architrave - front
//          let architraveFrontID = document.getElementById('door-frontArchitrave');
//          let architraveFrontValue = EDIT_DATA?.architrave?.front?.value;          
//          if (architraveFrontID && architraveFrontValue) {      
//              let optionExists = Array.from(architraveFrontID.options).some(
//                  option => option.value === architraveFrontValue
//              );             
   
//              if (optionExists) {            
//               architraveFrontID.value = architraveFrontValue;            
//              }else{
//               architraveFrontID.selectedIndex = 0;
//              }   
//              architraveFrontID.dispatchEvent(
//                new Event('change', { bubbles: true })
//              );      
//          }

//         },2000);

//         setTimeout(() => {
//          //Architrave - back
//          let architraveBackID = document.getElementById('door-backArchitrave');
//          let architraveBackValue = EDIT_DATA?.architrave?.back?.value;      
//          if (architraveBackID && architraveBackValue) {      
//              let optionExists = Array.from(architraveBackID.options).some(
//                  option => option.value === architraveBackValue
//              );    
   
//              if (optionExists) {
//               architraveBackID.value = architraveBackValue;            
//              }else{
//               architraveBackID.selectedIndex = 0;
//              }   
//              architraveBackID.dispatchEvent(
//                new Event('change', { bubbles: true })
//              );      
//          }
//         },2000);



//     }
 

//   }
// }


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
  }else{
    const optionExists = Array.from(dropdown.options).some(
        option => option.value === value
    );

    dropdown.value = optionExists ? value : dropdown.options[1]?.value; 
  }

  // Trigger change event
  dropdown.dispatchEvent(
      new Event("change", { bubbles: true })
  );

  // Wait for change event AJAX/loading to finish
  await waitForLoader($loaderDiv);
}

async function executeEdit() {

  if (!toolEditId || !editCartData?.description) return;

  const EDIT_DATA = JSON.parse(editCartData.description);
 

  await setDropdownValue(
      'door-locations',
      EDIT_DATA?.door?.location?.value,
      $('#loader')
  );

  await setDropdownValue(
      'door-design',
      EDIT_DATA?.door?.design?.value,
      $('#loader')
  );

  await setDropdownValue(
      'door-subdesign',
      EDIT_DATA?.door?.subDesign?.value,
      $('#loader')
  );

  await setDropdownValue(
      'door-models',
      EDIT_DATA?.door?.models?.value,
      $('#loader')
  );

  await setDropdownValue(
      'door-shades',
      EDIT_DATA?.door?.shades?.value,
      $('#loader')
  );

  await setDropdownValue(
    'door-frames',
    EDIT_DATA?.frame?.frame?.name,
    $('#loader')
  );

  await setDropdownValue(
    'door-frameType',
    EDIT_DATA?.frame?.type?.value,
    $('#loader')
  );

  await setDropdownValue(
    'door-frameTypeOptions',
    EDIT_DATA?.frame?.typeOption?.value,
    $('#loader')
  );

  await setDropdownValue(
    'door-frameSection',
    EDIT_DATA?.frame?.section?.value,
    $('#loader')
  );

  await setDropdownValue(
      'door-threshold',
      EDIT_DATA?.door?.threshold?.value,
      $('#loader')
  );

  await setDropdownValue(
      'door-orientation',
      EDIT_DATA?.door?.orientation?.value,
      $('#loader')
  );

  await setDropdownValue(
    'door-frontArchitrave',
    EDIT_DATA?.architrave?.front?.value,
    $('#loader')
  );

  await setDropdownValue(
    'door-backArchitrave',
    EDIT_DATA?.architrave?.back?.value,
    $('#loader')
  );

  // await setDropdownValue(
  //   'jamb-location',
  //   EDIT_DATA?.jamb?.location?.value,
  //   $('#loader')
  // );

  await setDropdownValue(
      'door-thickness',
      EDIT_DATA?.door?.thickness?.value,
      $('#loader')
  );

  console.log("All dropdowns completed");
}

if(toolEditId){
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



