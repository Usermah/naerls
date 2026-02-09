// NIGERIA LOCATION DATA
let nigeriaData = [];

// MOVE stateCoordinates to TOP - this fixes "Cannot access before initialization"
const stateCoordinates = {
    "Abia": { lat: 5.5320, lng: 7.4860 },
    "Adamawa": { lat: 9.3246, lng: 12.3986 },
    "Akwa Ibom": { lat: 4.9833, lng: 7.9333 },
    "Anambra": { lat: 6.2000, lng: 7.0667 },
    "Bauchi": { lat: 10.3130, lng: 9.8445 },
    "Bayelsa": { lat: 4.6372, lng: 6.1870 },
    "Benue": { lat: 7.3367, lng: 8.7945 },
    "Borno": { lat: 11.8333, lng: 13.1500 },
    "Cross River": { lat: 5.9500, lng: 8.5833 },
    "Delta": { lat: 5.9066, lng: 6.3286 },
    "Ebonyi": { lat: 6.2667, lng: 8.0667 },
    "Edo": { lat: 6.3380, lng: 5.6250 },
    "Ekiti": { lat: 7.6222, lng: 5.2200 },
    "Enugu": { lat: 6.4500, lng: 7.5000 },
    "Gombe": { lat: 10.2888, lng: 11.1679 },
    "Imo": { lat: 5.5270, lng: 7.0450 },
    "Jigawa": { lat: 12.1667, lng: 9.5167 },
    "Kaduna": { lat: 10.5105, lng: 7.4165 },
    "Kano": { lat: 12.0022, lng: 8.5920 },
    "Katsina": { lat: 12.9900, lng: 7.6000 },
    "Kebbi": { lat: 12.4500, lng: 4.1990 },
    "Kogi": { lat: 7.7946, lng: 6.7493 },
    "Kwara": { lat: 8.5000, lng: 4.5500 },
    "Lagos": { lat: 6.5244, lng: 3.3792 },
    "Nasarawa": { lat: 8.5000, lng: 8.5000 },
    "Niger": { lat: 9.6000, lng: 6.5500 },
    "Ogun": { lat: 7.1604, lng: 3.3451 },
    "Ondo": { lat: 7.2500, lng: 5.1950 },
    "Osun": { lat: 7.5833, lng: 4.5333 },
    "Oyo": { lat: 7.8500, lng: 3.5833 },
    "Plateau": { lat: 9.3333, lng: 9.8333 },
    "Rivers": { lat: 4.8023, lng: 6.9213 },
    "Sokoto": { lat: 13.0623, lng: 5.2430 },
    "Taraba": { lat: 8.0000, lng: 10.7667 },
    "Yobe": { lat: 12.0000, lng: 11.5000 },
    "Zamfara": { lat: 12.1667, lng: 6.6667 },
    "FCT": { lat: 9.0765, lng: 7.3986 }
};

// WAIT for DOM to be ready before accessing elements - this fixes "Cannot read properties of null"
document.addEventListener("DOMContentLoaded", function() {
    // Get DOM elements AFTER page loads
    const stateSelect = document.getElementById("state");
    const lgaSelect = document.getElementById("lga");
    const wardSelect = document.getElementById("ward");
    const latitudeInput = document.getElementById("latitude");
    const longitudeInput = document.getElementById("longitude");
    const ninInput = document.getElementById("nin");
    const ninError = document.getElementById("ninError");

    // Check if elements exist (debug)
    console.log("DEBUG - Elements found:");
    console.log("State:", stateSelect);
    console.log("LGA:", lgaSelect);
    console.log("Ward:", wardSelect);
    console.log("Latitude:", latitudeInput);
    console.log("Longitude:", longitudeInput);

    // Only proceed if critical elements exist
    if (!stateSelect || !latitudeInput || !longitudeInput) {
        console.error("Required form elements not found. Check your HTML IDs.");
        return;
    }

    // Load Nigeria state/LGA/ward JSON
    fetch("full.json")
      .then(res => res.json())
      .then(data => {
          nigeriaData = data;
          populateStates();
      })
      .catch(err => console.error("Error loading Nigeria data:", err));

    // Populate state dropdown
    function populateStates() {
        stateSelect.innerHTML = '<option value="">Select State</option>';
        nigeriaData.forEach(stateObj => {
            let option = document.createElement("option");
            option.value = stateObj.state;
            option.textContent = stateObj.state;
            stateSelect.appendChild(option);
        });
        console.log("States populated from JSON");
    }

    // Autofill coordinates whenever state/LGA/ward changes
    function autoFillCoordinates(state, lga, ward) {
        console.log("autoFillCoordinates called with:", {state, lga, ward});
        console.log("latitudeInput available:", !!latitudeInput);
        console.log("longitudeInput available:", !!longitudeInput);
        
        if (state && stateCoordinates[state] && latitudeInput && longitudeInput) {
            latitudeInput.value = stateCoordinates[state].lat;
            longitudeInput.value = stateCoordinates[state].lng;
            console.log(`✅ Coordinates set for ${state}: ${latitudeInput.value}, ${longitudeInput.value}`);
        } else {
            console.warn("❌ Could not set coordinates for:", state);
            if (latitudeInput) latitudeInput.value = "";
            if (longitudeInput) longitudeInput.value = "";
        }
    }

    // When state changes, populate LGAs & update coordinates
    stateSelect.addEventListener("change", function () {
        console.log("State changed to:", this.value);
        lgaSelect.innerHTML = '<option value="">Select LGA</option>';
        wardSelect.innerHTML = '<option value="">Select Ward</option>';

        let stateObj = nigeriaData.find(s => s.state === this.value);
        if (!stateObj) {
            console.log("State not found in nigeriaData");
            return;
        }

        console.log("Found state object, populating LGAs");
        stateObj.lgas.forEach(lgaObj => {
            let option = document.createElement("option");
            option.value = lgaObj.name;
            option.textContent = lgaObj.name;
            lgaSelect.appendChild(option);
        });

        autoFillCoordinates(this.value, "", "");
    });

    // When LGA changes, populate wards & update coordinates
    lgaSelect.addEventListener("change", function () {
        console.log("LGA changed to:", this.value);
        wardSelect.innerHTML = '<option value="">Select Ward</option>';

        let stateObj = nigeriaData.find(s => s.state === stateSelect.value);
        if (!stateObj) return;

        let lgaObj = stateObj.lgas.find(l => l.name === this.value);
        if (!lgaObj) return;

        lgaObj.wards.forEach(wardObj => {
            let option = document.createElement("option");
            option.value = wardObj.name;
            option.textContent = wardObj.name;
            wardSelect.appendChild(option);
        });

        autoFillCoordinates(stateSelect.value, this.value, "");
    });

    // When ward changes, update coordinates
    wardSelect.addEventListener("change", function () {
        console.log("Ward changed to:", this.value);
        autoFillCoordinates(stateSelect.value, lgaSelect.value, this.value);
    });

    // NIN VALIDATION
    if (ninInput) {
        ninInput.addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, '');
        });
    }

    // Keep other functions as they are but defined inside DOMContentLoaded
    function validateNIN() {
        if (!ninInput || ninInput.value.length !== 11) {
            if (ninError) ninError.style.display = "block";
            return false;
        } else {
            if (ninError) ninError.style.display = "none";
            return true;
        }
    }

    // Make payWithPaystack accessible globally
    window.payWithPaystack = function() {
        const form = document.getElementById("regForm");
        if (!form) {
            alert("Form not found!");
            return;
        }

        // Check all required fields
        const requiredFields = form.querySelectorAll("[required]");
        let allFilled = true;

        requiredFields.forEach(field => {
            if (field.type === "checkbox" && !field.checked) allFilled = false;
            else if (field.type !== "checkbox" && !field.value.trim()) allFilled = false;
        });

        // Check declaration checkbox
        const declarationChecked = document.getElementById("declaration")?.checked;

        if (!declarationChecked) {
            alert("You must agree to the declaration before proceeding.");
            return;
        }

        if (!validateNIN()) {
            alert("NIN must be exactly 11 digits.");
            return;
        }

        if (!allFilled) {
            alert("Please fill all required fields before proceeding to payment.");
            return;
        }

        let email = document.querySelector('input[name="email"]').value;
        let serviceType = document.querySelector('input[name="service_type"]:checked')?.value;
        if (!serviceType) {
            alert("Please select a service type.");
            return;
        }
        
        let amount = (serviceType === "id_plus_loan") ? 450000 : 150000; // in kobo

        let handler = PaystackPop.setup({
            key: 'pk_test_99b4220a43ce4311ce1bc2779916dc54257d7185',
            email: email,
            amount: amount,
            currency: "NGN",
            callback: function(response) {
                // Append hidden inputs and submit
                let refInput = document.createElement("input");
                refInput.type = "hidden";
                refInput.name = "payment_reference";
                refInput.value = response.reference;

                let serviceInput = document.createElement("input");
                serviceInput.type = "hidden";
                serviceInput.name = "service_type";
                serviceInput.value = serviceType;

                form.appendChild(refInput);
                form.appendChild(serviceInput);
                form.submit();
            },
            onClose: function() {
                alert("Payment cancelled.");
            }
        });

        handler.openIframe();
    };
    
    // Test function to manually trigger coordinates
    window.testCoordinates = function() {
        console.log("=== MANUAL TEST ===");
        console.log("State select value:", stateSelect.value);
        console.log("Available states in map:", Object.keys(stateCoordinates));
        
        if (stateSelect.value && stateCoordinates[stateSelect.value]) {
            latitudeInput.value = stateCoordinates[stateSelect.value].lat;
            longitudeInput.value = stateCoordinates[stateSelect.value].lng;
            console.log("✅ Manually set coordinates for", stateSelect.value);
        } else {
            // Set Lagos as default test
            latitudeInput.value = "6.5244";
            longitudeInput.value = "3.3792";
            console.log("⚠️ Set default Lagos coordinates for testing");
        }
    };
});