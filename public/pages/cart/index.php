<?php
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
    fn($item) => ($item['cartToOrderStatus'] ?? null) === false
));

$_SESSION['user']['cartCount'] = (string)((int)($totalRecords ?? 0));
?>

<main class="enquiry-page">

    <section class="enquiry-container">

        <a href="<?= url('/dhome') ?>">
            <div class="enquiry-logo">
                <img src="<?= url('assets/logo/company-logo.PNG') ?>" alt="Abhimanya Doors Logo">
            </div>
        </a>

        <div class="enquiry-toolbar">

            <h2>Enquiry List</h2>

            <div class="enquiry-search">
                <input type="search" id="enquirySearch" placeholder="-search-" aria-label="Search enquiries">
            </div>

            <a href="order" class="enquiry-add-button">
                Go To Order
            </a>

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
                        <th>Place Order</th>
                    </tr>
                </thead>

                <tbody id="enquiryTableBody">

                    <?php if (!empty($cartData['data']) && $totalRecords > 0) : ?>

                        <?php foreach ($cartData['data'] as $index => $item) : ?>

                            <?php if (($item['cartToOrderStatus'] ?? null) === false) : ?>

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

                                $id = $item['_id'] ?? false;
                                var_dump($id);
                                $encryptedId = encryptData($id);
                                $editUrl = $encryptedId !== false
                                    ? url('/tools?edit=' . $encryptedId)
                                    : '#';
                                ?>

                                <tr class="enquiry-row">

                                    <!-- Product Image -->
                                    <td>
                                        <img src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>" width="60" height="60" style="border-radius:50%; object-fit:cover;" alt="Door Image">
                                    </td>

                                    <!-- Date -->
                                    <td>
                                        <span class="enquiry-label">
                                            <?= !empty($item['updatedAt'])
                                                ? date('jS M Y', strtotime($item['updatedAt']))
                                                : '-' ?>
                                        </span>
                                    </td>

                                    <!-- Enquiry Number -->
                                    <td>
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

                                        <input type="hidden" class="cart-item-id" value="<?= htmlspecialchars((string)$item['_id'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="number" class="enquiry-quantity" name="quantity" min="1" step="1" value="<?= htmlspecialchars(
                                                                                                                                    (string)($item['quantity'] ?? 1),
                                                                                                                                    ENT_QUOTES,
                                                                                                                                    'UTF-8'
                                                                                                                                ) ?>" aria-label="Quantity">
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
                                        <i class="bi bi-arrow-right-circle-fill enquiry-order-button" data-enquiry-no="<?= htmlspecialchars($item['customerCode'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                        </i>

                                        <i class="bi bi-basket2 delete-cart-button"></i>
                                        <a href="<?= $editUrl; ?>"><i class="bi bi-pencil"></i></a>
                                    </td>
                                </tr>

                            <?php endif; ?>

                        <?php endforeach; ?>

                        <!-- Grand Total -->
                        <tr class="enquiry-grand-total-row">

                            <td colspan="6" style="text-align:right;">
                                <strong>Grand Total:</strong>
                            </td>

                            <td>
                                INR
                                <strong id="enquiryGrandTotal">0.00</strong>
                            </td>
                            <td> <i id="bulk-order-button" class="bi bi-arrow-right-circle-fill"></i> </td>
                        </tr>

                    <?php else : ?>

                        <tr id="enquiryEmptyRow">
                            <td colspan="8" class="enquiry-empty">
                                No cart items available.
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

<div class="enquiry-modal" id="deleteModal" hidden>

    <div class="enquiry-modal-overlay"></div>

    <div class="enquiry-modal-card" role="dialog" aria-modal="true" aria-labelledby="enquiryModalTitle">

        <!-- Popup Header -->
        <div class="enquiry-modal-header">

            <div class="enquiry-modal-product">

                <div class="enquiry-modal-heading">

                    <h3 id="enquiryModalTitle">Delete</h3>

                    <p id="enquiryModalSubtitle">
                        Are you sure want to delete this item ?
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

            <button type="button" class="enquiry-edit-button" id="cartDeleteButton">

                Delete

            </button>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
    window.APP_CONFIG = <?= json_encode([
                            'updateCartQuantity' => rtrim(getenv('APP_API_URL'), '/') . '/cart',
                            'bulkOrder' => rtrim(getenv('APP_API_URL'), '/') . '/cart/bulk-order',
                            'api_token' => $_SESSION['api_token'] ?? null,
                            'cartCount' => $_SESSION['user']['cartCount'] ?? 0,
                            'orderUrl' => htmlspecialchars(url('order')),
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
            api_token,
            orderUrl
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
                    window.location.href = orderUrl;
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

    updateEnquiryGrandTotal();


    // ==================================
    // VIEW MORE POPUP
    // ==================================

    const enquiryModal = document.getElementById('enquiryDetailsModal');

    const deleteModal = document.getElementById('deleteModal');

    const deleteBtn = document.getElementById('cartDeleteButton');
    let storeDeleteId = "";
    let storeDeleteRow = "";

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



    // delete Cart quantity
    async function deleteCartQuantity(id) {
        const {
            updateCartQuantity,
            api_token
        } = window.APP_CONFIG;

        try {
            const response = await axios.delete(`${updateCartQuantity}/${id}`, {
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${api_token}`,
                },
            });

            if (response.data.success) {
                console.log("Quantity deleted successfully");
                storeDeleteId = "";
                if (storeDeleteRow) {
                    storeDeleteRow.remove();
                    storeDeleteRow = "";
                    updateEnquiryGrandTotal();
                    updateCartCount();
                    deleteModal.hidden = true;



                    const totalRows = document.querySelectorAll('.enquiry-row').length;
                    if (totalRows == 0) {
                        window.location.reload();
                    }
                }
            }

            console.log("track upload response:", response.data);
        } catch (error) {
            console.error("Request failed:", error.response?.data || error.message);
            deleteModal.hidden = true;
        }
    }


    // Display nested JSON details dynamically
    function flattenDetails(data, result = {}) {
        Object.entries(data).forEach(([key, value]) => {

            if (value && typeof value === 'object' && !Array.isArray(value)) {

                if (value.name !== undefined) {
                    result[key] = value.name;
                } else {
                    flattenDetails(value, result);
                }

            }
        });

        return result;
    }

    function formatDetailLabel(key) {
        return key
            .replace(/([A-Z])/g, ' $1')
            .replace(/^./, str => str.toUpperCase());
    }

    // Open popup
    document.querySelectorAll('.enquiry-view-more').forEach(button => {

        button.addEventListener('click', function() {

            const title = this.dataset.title || 'Door Details';

            const enquiryNo = this.dataset.enquiryNo || '';

            const doorImage = this.dataset.doorImage || '';


            let details = {};

            try {

                details = JSON.parse(this.dataset.details || '{}');

            } catch (error) {

                console.error('Invalid enquiry details JSON:', error);

            }

            modalTitle.textContent = title;

            modalSubtitle.textContent =
                'Customization details · ' + enquiryNo;


            // Clear previous popup content
            modalDetails.replaceChildren();


            const detail = flattenDetails(details);

            const detailItems = Object.entries(detail).map(([key, value]) => ({
                key: formatDetailLabel(key),
                name: value
            }));

            if (detailItems.length === 0) {

                const emptyMessage = document.createElement('p');

                emptyMessage.className = 'enquiry-modal-empty';

                emptyMessage.textContent = 'No customization details available.';

                modalDetails.appendChild(emptyMessage);

            } else {

                document.querySelector(".enquiry-modalimage").style.backgroundImage =
                    `url('${doorImage}')`;

                detailItems.forEach(item => {

                    const row = document.createElement('div');
                    row.className = 'enquiry-modal-detail-row';

                    const label = document.createElement('span');
                    label.className = 'enquiry-modal-detail-label';
                    label.textContent = item.key;

                    const value = document.createElement('strong');
                    value.className = 'enquiry-modal-detail-value';
                    value.textContent = item.name;

                    row.appendChild(label);
                    row.appendChild(value);

                    modalDetails.appendChild(row);
                });
            }
            enquiryModal.hidden = false;

            document.body.classList.add('enquiry-modal-open');

        });

    });


    // Close popup
    function closeEnquiryModal() {

        enquiryModal.hidden = true;
        deleteModal.hidden = true;

        document.body.classList.remove('enquiry-modal-open');
    }


    document.querySelectorAll('.enquiry-modal-close').forEach(button => {

        button.addEventListener('click', closeEnquiryModal);

    });


    // Close when clicking outside popup
    enquiryModal.querySelector('.enquiry-modal-overlay').addEventListener('click', closeEnquiryModal);


    // Close using Escape key
    document.addEventListener('keydown', function(e) {

        if (e.key === 'Escape' && !enquiryModal.hidden) {

            closeEnquiryModal();

        }

    });


    // ==================================
    // EXISTING PLACE ORDER VALIDATION
    // ==================================

    // document.querySelectorAll('.enquiry-order-button').forEach(function(button) {

    //     button.addEventListener('click', function() {

    //         const row = this.closest('.enquiry-row');

    //         const quantityInput = row.querySelector('.enquiry-quantity');

    //         const quantity = Number(quantityInput.value);

    //         if (!Number.isInteger(quantity) || quantity < 1) {

    //             alert('Please enter a valid quantity.');

    //             quantityInput.focus();

    //             return;

    //         }

    //         const enquiryNo = this.dataset.enquiryNo;

    //         console.log({
    //             enquiry_no: enquiryNo,
    //             quantity: quantity
    //         });

    //     });

    // });


    // Delete cart button

    document.querySelectorAll('.delete-cart-button').forEach(function(button) {

        button.addEventListener('click', function(e) {
            const row = e.target.closest('.enquiry-row');
            storeDeleteId = row.querySelector('.cart-item-id').value;
            storeDeleteRow = row;

            deleteModal.hidden = false;
        });

    });

    deleteBtn.addEventListener('click', function() {
        if (storeDeleteId) {
            deleteCartQuantity(storeDeleteId);
        }
    })

    // Place order button

    document.querySelectorAll('.enquiry-order-button').forEach(function(button) {

        button.addEventListener('click', function(e) {
            const row = e.target.closest('.enquiry-row');
            const id = row.querySelector('.cart-item-id').value;
            storeDeleteRow = row;

            const formData = {
                cartToOrderStatus: true,
                orderStatus: "Pending",
                orderDate: new Date()
            };

            updateCartQuantity(id, formData, "placeOrder");
        });

    });

    //Bulk order 

    document.addEventListener("click", async function(event) {

        if (event.target.closest("#bulk-order-button")) {

            const {
                bulkOrder,
                api_token,
                orderUrl
            } = window.APP_CONFIG;

            const cartItemIds = [];

            document.querySelectorAll(".cart-item-id").forEach(function(input) {
                cartItemIds.push(input.value);
            });

            if (cartItemIds.length === 0) {
                alert("No cart items selected");
                return;
            }    

            try {
                const response = await axios.post(bulkOrder, {
                    cartItemIds: cartItemIds
                }, {
                    headers: {
                        "Content-Type": "application/json",
                        Authorization: `Bearer ${api_token}`,
                    },
                });

                if (response.data.success) {
                    window.location.href = orderUrl;
                }

            } catch (error) {
                console.error("Bulk order error:", error);
            }
        }

    });
</script>