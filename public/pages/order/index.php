<?php
date_default_timezone_set('Asia/Kolkata');
require_once __DIR__ . '/../../../app/includes/header.php';

$url = rtrim(getenv('APP_API_URL'), '/') . '/cart?customerCode=' . urlencode($_SESSION['user']['customerCode']);

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPGET => true,
    CURLOPT_HTTPHEADER => [
        "Accept: application/json",
        "Authorization: Bearer " . $_SESSION['api_token']
    ]
]);

$response = curl_exec($ch);
$cartData = json_decode($response, true);

curl_close($ch);

$cartData = is_array($cartData) ? $cartData : [];

$totalRecords = count(array_filter(
    $cartData['data'] ?? [],
    fn ($item) => ($item['cartToOrderStatus'] ?? null) === true
));

$CarttotalRecords = count(array_filter(
    $cartData['data'] ?? [],
    fn ($item) => ($item['cartToOrderStatus'] ?? null) === false
));
$_SESSION['user']['cartCount'] = (string)((int)($CarttotalRecords ?? 0));
?>

<main class="enquiry-page">

    <div id="loader" style="
        display: none !important;
        position: absolute;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: 999999999;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
      ">
        <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem"></div>
    </div>

    <section class="enquiry-container">

        <a href="<?= url('/dhome') ?>">
            <div class="enquiry-logo">
                <img src="<?= url('assets/logo/company-logo.PNG') ?>" alt="Abhimanya Doors Logo">
            </div>
        </a>

        <div class="enquiry-toolbar">

            <h2>Orders List</h2>

            <div class="enquiry-search">
                <input type="search" id="enquirySearch" placeholder="-search-" aria-label="Search enquiries">
            </div>

        </div>

        <!-- Enquiry Table -->
        <div class="enquiry-table-wrapper">

            <table class="enquiry-table">

                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Date</th>
                        <th>E. No</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Order Status</th>
                    </tr>
                </thead>

                <tbody id="enquiryTableBody">

                    <?php if (!empty($cartData['data']) && $totalRecords > 0) : ?>

                        <?php foreach ($cartData['data'] as $index => $item) : ?>

                            <?php if ($item['cartToOrderStatus'] === true) : ?>

                                <?php
                                $description = json_decode($item['description'] ?? '{}', true);

                                $description = is_array($description) ? $description : [];

                                $door = $description['door'] ?? [];

                                $imageUrl = rtrim(getenv('APP_BACKEND_URL'), '/') . "/" . ($item['frontImage'] ?? '');

                                $popupDetails = htmlspecialchars(
                                    json_encode($description, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>

                                <tr class="enquiry-row">

                                    <!-- Product Image -->
                                    <td>
                                        <img src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>" width="60" height="60" style="border-radius:50%; object-fit:cover;" alt="Door Image">
                                    </td>

                                    <!-- Date -->
                                    <td>
                                        <span class="enquiry-label">
                                            <?= !empty($item['orderDate'])
                                                ? date('jS M Y h:i A', strtotime($item['orderDate']))
                                                : '-' ?>
                                        </span>
                                    </td>

                                    <!-- Enquiry Number -->
                                    <td>
                                        <input type="hidden" class="cart-item-id" value="<?= htmlspecialchars((string)$item['_id'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($item['customerCode'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <!-- Title -->
                                    <td>
                                        <?= htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <!-- Description + View More -->
                                    <td class="enquiry-description-cell">

                                        <span class="enquiry-label enquiry-description">
                                            <?= htmlspecialchars($door['design']['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </span>

                                        <button type="button" class="enquiry-view-more" data-title="<?= htmlspecialchars($item['title'] ?? 'Door Details', ENT_QUOTES, 'UTF-8') ?>" data-enquiry-no="<?= htmlspecialchars($item['customerCode'] ?? '', ENT_QUOTES, 'UTF-8') ?>" data-door-image="<?= $imageUrl ?? '' ?>" data-details="<?= $popupDetails ?>">

                                            View More

                                        </button>

                                    </td>

                                    <!-- Quantity -->
                                    <td>

                                        <?= htmlspecialchars($item['quantity'] ?? '', ENT_QUOTES, 'UTF-8') ?>


                                    </td>

                                    <!-- Price -->
                                    <td>
                                        <span class="enquiry-total-price" data-unit-price="<?= htmlspecialchars(
                                                                                                (string)($item['price'] ?? 0),
                                                                                                ENT_QUOTES,
                                                                                                'UTF-8'
                                                                                            ) ?>">

                                            <?= number_format(
                                                (float)($item['price'] ?? 0) * (int)($item['quantity'] ?? 1),
                                                2,
                                                '.',
                                                ''
                                            ) ?>

                                        </span>
                                    </td>

                                    <!-- Place Order -->
                                    <td>
                                        <span class="orderStatustxt"><?= htmlspecialchars($item['orderStatus'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php if ($item['orderStatus'] !== "cancelled") : ?>
                                            <button type="button" class="order-cancel-button">
                                                Cancel
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                            <?php endif; ?>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr id="enquiryEmptyRow">
                            <td colspan="8" class="enquiry-empty">
                                No order items available.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>


<!-- ==================================
     PRODUCT DETAILS POPUP
=================================== -->

<div class="enquiry-modal" id="enquiryDetailsModal" hidden>

    <div class="enquiry-modal-overlay"></div>

    <div class="enquiry-modal-card" role="dialog" aria-modal="true" aria-labelledby="enquiryModalTitle">

        <!-- Popup Header -->
        <div class="enquiry-modal-header">

            <div class="enquiry-modal-product">

                <!-- Image placeholder: Senior developer can connect dynamic image here -->
                <div class="enquiry-modalimage">
                </div>

                <div class="enquiry-modal-heading">

                    <h3 id="enquiryModalTitle">Bathroom Door</h3>

                    <p id="enquiryModalSubtitle">
                        Customization details
                    </p>

                </div>

            </div>

            <button type="button" class="enquiry-modal-close" aria-label="Close popup">

                &times;

            </button>

        </div>

        <!-- Dynamic Customization Details -->
        <div class="enquiry-modal-details" id="enquiryModalDetails">

        </div>

    </div>

</div>


<!-- ==================================
    DELETE - POPUP
=================================== -->

<div class="enquiry-modal" id="orderCancelModal" hidden>

    <div class="enquiry-modal-overlay"></div>

    <div class="enquiry-modal-card" role="dialog" aria-modal="true" aria-labelledby="enquiryModalTitle">

        <!-- Popup Header -->
        <div class="enquiry-modal-header">

            <div class="enquiry-modal-product">

                <div class="enquiry-modal-heading">

                    <h3 id="enquiryModalTitle">Delete</h3>

                    <p id="enquiryModalSubtitle">
                        Are you sure want to cancel this order ?
                    </p>

                </div>

            </div>

            <button type="button" class="enquiry-modal-close" aria-label="Close popup">

                &times;

            </button>

        </div>

        <!-- Dynamic Customization Details -->
        <div class="enquiry-modal-details" id="enquiryModalDetails">

        </div>

        <!-- Popup Footer -->
        <div class="enquiry-modal-footer">

            <button type="button" class="enquiry-modal-close enquiry-close-button">

                Close

            </button>

            <button type="button" class="enquiry-edit-button" id="orderCancelButton">

                Cancel

            </button>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
    const $loaderDiv = document.getElementById('loader');
    window.APP_CONFIG = <?= json_encode([
                            'updateCartQuantity' => rtrim(getenv('APP_API_URL'), '/') . '/cart',
                            'api_token' => $_SESSION['api_token'] ?? null,
                            'cartCount' => $_SESSION['user']['cartCount'] ?? 0,
                        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    // Cart count
    const cartCountElement = document.getElementById('cartCount');
    let quantityTimers = {};

    if (cartCountElement) {
        cartCountElement.textContent = window.APP_CONFIG.cartCount;
    }


    // ==================================
    // SEARCH FUNCTIONALITY
    // ==================================

    const searchInput = document.getElementById('enquirySearch');
    const tableBody = document.getElementById('enquiryTableBody');

    searchInput.addEventListener('input', function() {

        const searchText = this.value.trim().toLowerCase();

        const rows = tableBody.querySelectorAll('.enquiry-row');

        rows.forEach(function(row) {

            const rowText = row.textContent.toLowerCase();

            row.style.display = rowText.includes(searchText) ? '' : 'none';

        });

    });


    // ==================================
    // GRAND TOTAL CALCULATION
    // ==================================

    function updateEnquiryGrandTotal() {

        let grandTotal = 0;

        document.querySelectorAll(".enquiry-row").forEach(row => {

            const quantityInput = row.querySelector(".enquiry-quantity");
            const priceElement = row.querySelector(".enquiry-total-price");

            const quantity = Math.max(1, parseInt(quantityInput.value) || 1);

            const unitPrice = parseFloat(priceElement.dataset.unitPrice) || 0;

            const totalPrice = quantity * unitPrice;

            priceElement.textContent = totalPrice.toFixed(2);

            grandTotal += totalPrice;

        });

        const grandTotalElement = document.getElementById("enquiryGrandTotal");

        if (grandTotalElement) {
            grandTotalElement.textContent = grandTotal.toFixed(2);
        }

    }

    //Update - cart count
    async function updateCartCount() {
        try {
            window.APP_CONFIG.cartCount = window.APP_CONFIG.cartCount - 1;
            if (cartCountElement) {
                cartCountElement.textContent = window.APP_CONFIG.cartCount;
            }
            const response = await axios.delete('update-session.php', {
                cartCount: window.APP_CONFIG.cartCount
            });
        } catch (error) {
            console.error("Request failed:", error.response?.data || error.message);
        }
    }


    // Update Cart quantity
    async function updateCartQuantity(id, formData, workType) {
        const {
            updateCartQuantity,
            api_token
        } = window.APP_CONFIG;

        try {
            const response = await axios.put(`${updateCartQuantity}/${id}`, formData, {
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${api_token}`,
                },
            });

            if (response.data.success) {
                console.log("Quantity updated successfully");
                if (workType === "placeOrder") {
                    storeDeleteRow.remove();
                    storeDeleteRow = "";
                    updateEnquiryGrandTotal();
                    updateCartCount();

                    const totalRows = document.querySelectorAll('.enquiry-row').length;
                    if (totalRows == 0) {
                        window.location.reload();
                    }
                }
            }

            console.log("track upload response:", response.data);
        } catch (error) {
            console.error("Request failed:", error.response?.data || error.message);
        }
    }


    document.addEventListener("input", function(e) {
        const row = e.target.closest('tr');
        const id = row.querySelector('.cart-item-id').value;
        const quantity = parseInt(e.target.value, 10);
        const priceElement = row.querySelector('.enquiry-total-price');
        const unitPrice = parseFloat(priceElement.dataset.unitPrice);
        const totalPrice = (unitPrice * quantity)?.toFixed(2);

        clearTimeout(quantityTimers[id]);

        if (!Number.isInteger(quantity) || quantity < 1) {
            return;
        }

        quantityTimers[id] = setTimeout(() => {

            const formData = {
                quantity: quantity
            };

            updateCartQuantity(id, formData);

        }, 500);


        if (e.target.classList.contains("enquiry-quantity")) {
            updateEnquiryGrandTotal();
        }

    });

    //updateEnquiryGrandTotal();


    // ==================================
    // VIEW MORE POPUP
    // ==================================

    const enquiryModal = document.getElementById('enquiryDetailsModal');

    const orderCancelModal = document.getElementById('orderCancelModal');

    const orderCancelBtn = document.getElementById('orderCancelButton');
    let storeOrderId = "";
    let storeOrderRow = "";

    const modalTitle = document.getElementById('enquiryModalTitle');

    const modalSubtitle = document.getElementById('enquiryModalSubtitle');

    const modalDetails = document.getElementById('enquiryModalDetails');


    // Convert field names into readable labels
    function formatDetailLabel(key) {

        return key
            .replace(/([a-z])([A-Z])/g, '$1 $2')
            .replace(/[_-]/g, ' ')
            .replace(/\b\w/g, char => char.toUpperCase());

    }


    // order - cancel
    async function orderCancel(id, formData) {
        const {
            updateCartQuantity,
            api_token
        } = window.APP_CONFIG;

        try {
            const response = await axios.put(`${updateCartQuantity}/${id}`, formData, {
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${api_token}`,
                },
            });

            if (response.data.success) {

                if (!storeOrderRow) return;

                // Find order status in selected row
                const orderStatusTxt = storeOrderRow.querySelector('.orderStatustxt');

                // Find cancel button in selected row
                const cancelButton = storeOrderRow.querySelector('.order-cancel-button');

                // Update status text
                if (orderStatusTxt) {
                    orderStatusTxt.textContent = "Cancelled";
                }

                // Remove cancel button
                if (cancelButton) {
                    cancelButton.remove();
                }

                // Close modal
                orderCancelModal.hidden = true;

                // Reset selected row
                storeOrderRow = null;
                $loaderDiv.style.display = "none";
            }
        } catch (error) {
            console.error("Request failed:", error.response?.data || error.message);
            $loaderDiv.style.display = "none";
        }
    }


    
// ==================================
// VIEW MORE POPUP - GROUPED DETAILS
// ==================================

// Convert nested JSON into dynamic label/value fields
function flattenDetails(data, result = {}, parentPath = "") {
    if (!data || typeof data !== "object") {
        return result;
    }

    Object.entries(data).forEach(([key, value]) => {
        const currentPath = parentPath
            ? `${parentPath}.${key}`
            : key;

        if (value === null || value === undefined || value === "") {
            return;
        }

        if (Array.isArray(value)) {
            value.forEach((item, index) => {
                if (item && typeof item === "object") {
                    flattenDetails(item, result, `${currentPath}.${index}`);
                } else if (item !== null && item !== undefined && item !== "") {
                    result[`${currentPath}.${index}`] = {
                        label: formatDetailLabel(key),
                        value: item
                    };
                }
            });

            return;
        }

        if (typeof value === "object") {
            if (
                value.name !== undefined &&
                value.name !== null &&
                value.name !== ""
            ) {
                result[currentPath] = {
                    label: formatDetailLabel(key),
                    value: value.name
                };
            } else {
                flattenDetails(value, result, currentPath);
            }

            return;
        }

        result[currentPath] = {
            label: formatDetailLabel(key),
            value: value
        };
    });

    return result;
}


// Identify the correct section from the original data path
function getDetailSection(path) {
    const normalizedPath = path.toLowerCase();

    if (normalizedPath.includes("jamb")) {
        return "jamb";
    }

    if (normalizedPath.includes("architrave")) {
        return "architrave";
    }

    if (normalizedPath.includes("thickness")) {
        return "thickness";
    }

    return "door";
}


// Render all sections dynamically
function renderGroupedDetails(data) {
    const details = flattenDetails(data);

    const dimensionFields = {
        height: null,
        width: null,
        thickness: null
    };

    const thicknessCandidates = [];

    // Find Height, Width and Thickness values
    Object.entries(details).forEach(([path, detail]) => {
        const normalizedPath =
            `${path} ${detail.label}`.toLowerCase();

        // Do not use Jamb / Architrave dimensions
        if (
            normalizedPath.includes("jamb") ||
            normalizedPath.includes("architrave")
        ) {
            return;
        }

        const numericValue = Number(
            String(detail.value).replace(/,/g, "").trim()
        );

        if (!Number.isFinite(numericValue) || numericValue <= 0) {
            return;
        }

        if (
            !dimensionFields.height &&
            normalizedPath.includes("height")
        ) {
            dimensionFields.height = {
                path,
                value: detail.value
            };
        }

        if (
            !dimensionFields.width &&
            normalizedPath.includes("width")
        ) {
            dimensionFields.width = {
                path,
                value: detail.value
            };
        }

        if (normalizedPath.includes("thickness")) {
            thicknessCandidates.push({
                path,
                value: detail.value,
                numericValue
            });
        }
    });

    // Use the larger door-thickness value for the combined dimension
    thicknessCandidates.sort(
        (a, b) => b.numericValue - a.numericValue
    );

    dimensionFields.thickness = thicknessCandidates[0] || null;

    // Do not display the selected dimension values again separately
    const hiddenPaths = new Set();

    Object.values(dimensionFields).forEach(field => {
        if (field) {
            hiddenPaths.add(field.path);
        }
    });

    const sections = [
        { id: "door", title: "Door Options" },
        { id: "jamb", title: "Jamb Options" },
        { id: "architrave", title: "Architrave Options" },
        { id: "thickness", title: "Thickness Options" }
    ];

    modalDetails.replaceChildren();

    sections.forEach(section => {
        const sectionDetails = Object.entries(details).filter(([path]) => {
            if (hiddenPaths.has(path)) {
                return false;
            }

            return getDetailSection(path) === section.id;
        });

        const sectionElement = document.createElement("div");
        sectionElement.className = "enquiry-detail-section";

        const heading = document.createElement("div");
        heading.className = "enquiry-detail-section-title";
        heading.textContent = section.title;

        const content = document.createElement("div");
        content.className = "enquiry-detail-section-content";

        sectionDetails.forEach(([path, detail]) => {
            const row = document.createElement("div");
            row.className = "enquiry-modal-detail-row";

            const label = document.createElement("div");
            label.className = "enquiry-modal-detail-label";
            label.textContent = detail.label;

            const value = document.createElement("div");
            value.className = "enquiry-modal-detail-value";
            value.textContent = String(detail.value);

            row.appendChild(label);
            row.appendChild(value);
            content.appendChild(row);
        });

        // Show combined Height × Width × Thickness in Door Options
        const hasAllDimensions =
            dimensionFields.height &&
            dimensionFields.width &&
            dimensionFields.thickness;

        if (section.id === "door" && hasAllDimensions) {
            const dimensionRow = document.createElement("div");
            dimensionRow.className =
                "enquiry-modal-detail-row enquiry-dimension-row";

            const dimensionLabel = document.createElement("div");
            dimensionLabel.className = "enquiry-modal-detail-label";
            dimensionLabel.textContent =
                "Frame";

            const dimensionValue = document.createElement("div");
            dimensionValue.className = "enquiry-modal-detail-value";

            dimensionValue.textContent = [
                dimensionFields.height.value,
                dimensionFields.width.value,
                dimensionFields.thickness.value
            ].join(" × ");

            dimensionRow.appendChild(dimensionLabel);
            dimensionRow.appendChild(dimensionValue);
            content.appendChild(dimensionRow);
        }

        if (
            sectionDetails.length > 0 ||
            (section.id === "door" && hasAllDimensions)
        ) {
            sectionElement.appendChild(heading);
            sectionElement.appendChild(content);
            modalDetails.appendChild(sectionElement);
        }
    });

    if (modalDetails.children.length === 0) {
        const emptyMessage = document.createElement("p");
        emptyMessage.className = "enquiry-modal-empty";
        emptyMessage.textContent =
            "No customization details available.";

        modalDetails.appendChild(emptyMessage);
    }
}


// Open View More popup
document.querySelectorAll(".enquiry-view-more").forEach(button => {
    button.addEventListener("click", function () {
        const title = this.dataset.title || "Door Details";
        const enquiryNo = this.dataset.enquiryNo || "";
        const doorImage = this.dataset.doorImage || "";

        let details = {};

        try {
            details = JSON.parse(this.dataset.details || "{}");
        } catch (error) {
            console.error("Invalid order details JSON:", error);
        }

        modalTitle.textContent = title;

        modalSubtitle.textContent =
            "Customization details · " + enquiryNo;

        // Set the selected order's image
        const imageElement =
            enquiryModal.querySelector(".enquiry-modalimage");

        if (imageElement) {
            imageElement.style.backgroundImage = doorImage
                ? `url("${doorImage.replace(/["\\]/g, "")}")`
                : "none";
        }

        // Render grouped dynamic details
        renderGroupedDetails(details);

        // Open popup
        enquiryModal.hidden = false;
        document.body.classList.add("enquiry-modal-open");
    });
});

// ==================================
// POPUP CLOSE FUNCTIONALITY
// ==================================

// Close a specific popup
function closePopup(modal) {
    if (!modal) return;

    modal.hidden = true;
    document.body.classList.remove("enquiry-modal-open");
}


// VIEW MORE POPUP - X BUTTON
const viewMoreCloseButton =
    enquiryModal.querySelector(".enquiry-modal-close");

if (viewMoreCloseButton) {
    viewMoreCloseButton.addEventListener("click", function (event) {
        event.preventDefault();
        event.stopPropagation();

        closePopup(enquiryModal);
    });
}


// VIEW MORE POPUP - OUTSIDE CLICK
const viewMoreOverlay =
    enquiryModal.querySelector(".enquiry-modal-overlay");

if (viewMoreOverlay) {
    viewMoreOverlay.addEventListener("click", function () {
        closePopup(enquiryModal);
    });
}


// ORDER CANCEL POPUP - X AND CLOSE BUTTONS
orderCancelModal.querySelectorAll(".enquiry-modal-close").forEach(button => {
    button.addEventListener("click", function (event) {
        event.preventDefault();
        event.stopPropagation();

        closePopup(orderCancelModal);
    });
});


// ORDER CANCEL POPUP - OUTSIDE CLICK
const orderCancelOverlay =
    orderCancelModal.querySelector(".enquiry-modal-overlay");

if (orderCancelOverlay) {
    orderCancelOverlay.addEventListener("click", function () {
        closePopup(orderCancelModal);
    });
}


// CLOSE POPUPS USING ESCAPE KEY
document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
        if (!enquiryModal.hidden) {
            closePopup(enquiryModal);
        }

        if (!orderCancelModal.hidden) {
            closePopup(orderCancelModal);
        }
    }
});



    // ==================================
    // EXISTING PLACE ORDER VALIDATION
    // ==================================

    document.querySelectorAll('.enquiry-order-button').forEach(function(button) {

        button.addEventListener('click', function() {

            const row = this.closest('.enquiry-row');

            const quantityInput = row.querySelector('.enquiry-quantity');

            const quantity = Number(quantityInput.value);

            if (!Number.isInteger(quantity) || quantity < 1) {

                alert('Please enter a valid quantity.');

                quantityInput.focus();

                return;

            }

            const enquiryNo = this.dataset.enquiryNo;

            console.log({
                enquiry_no: enquiryNo,
                quantity: quantity
            });

        });

    });


    // Place order button

    document.querySelectorAll('.enquiry-order-button').forEach(function(button) {

        button.addEventListener('click', function(e) {
            const row = e.target.closest('.enquiry-row');
            const id = row.querySelector('.cart-item-id').value;
            storeDeleteRow = row;

            const formData = {
                cartToOrderStatus: true,
                orderStatus: "Pending"
            };

            updateCartQuantity(id, formData, "placeOrder");
        });

    });

    // Delete cart button

    document.querySelectorAll('.order-cancel-button').forEach(function(button) {

        button.addEventListener('click', function(e) {
            const row = e.target.closest('.enquiry-row');
            storeOrderId = row.querySelector('.cart-item-id').value;
            storeOrderRow = row;

            orderCancelModal.hidden = false;
        });

    });

    orderCancelBtn.addEventListener('click', function() {
        if (storeOrderId) {
            $loaderDiv.style.display = "flex";
            const formData = {
                orderStatus: "cancelled"
            };

            orderCancel(storeOrderId, formData);
        }
    })
</script>