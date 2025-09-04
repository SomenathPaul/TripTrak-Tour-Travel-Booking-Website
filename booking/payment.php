<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            background: url("./paymentback.jpg");
            background-position: center;
            background-size: cover;
        }

        .form-container {
            margin-top: 50px;
            background-color: #ffffffac;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .form-heading {
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: 600;
        }

        .btn-primary {
            background-color: #007bff;
        }

        .form-group label {
            font-weight: 500;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="form-container col-md-6 offset-md-3">
            <h2 class="form-heading text-center">Payment Details</h2>
            <form id="payment_form" action="process_payment.php" method="post">

                <!-- Payment Method Selection -->
                <div class="form-group">
                    <label for="payment_method">Select Payment Method</label>
                    <select class="form-control" id="payment_method" name="payment_method" required>
                        <option value="">Choose a method...</option>
                        <option value="credit_card">Credit Card</option>
                        <option value="paypal">PayPal</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>
                </div>

                <!-- Payment Details for Credit Card -->
                <div id="credit_card_section" style="display:none;">
                    <div class="form-group">
                        <label for="card_name">Cardholder's Name</label>
                        <input type="text" class="form-control required-field" id="card_name" name="card_name"
                            placeholder="Enter cardholder's name">
                    </div>

                    <div class="form-group">
                        <label for="card_number">Card Number</label>
                        <input type="text" class="form-control required-field" id="card_number" name="card_number"
                            placeholder="Enter card number">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="expiry_date">Expiry Date</label>
                                <input type="text" class="form-control required-field" id="expiry_date"
                                    name="expiry_date" placeholder="MM/YY">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cvv">CVV</label>
                                <input type="text" class="form-control required-field" id="cvv" name="cvv"
                                    placeholder="CVV">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PayPal Section -->
                <div id="paypal_section" style="display:none;">
                    <div class="form-group">
                        <label for="paypal_email">PayPal Email</label>
                        <input type="email" class="form-control required-field" id="paypal_email" name="paypal_email"
                            placeholder="Enter your PayPal email">
                    </div>
                </div>

                <!-- Bank Transfer Section -->
                <div id="bank_transfer_section" style="display:none;">
                    <div class="form-group">
                        <label for="bank_account">Bank Account Number</label>
                        <input type="text" class="form-control required-field" id="bank_account" name="bank_account"
                            placeholder="Enter your bank account number">
                    </div>

                    <div class="form-group">
                        <label for="bank_name">Bank Name</label>
                        <input type="text" class="form-control required-field" id="bank_name" name="bank_name"
                            placeholder="Enter your bank's name">
                    </div>

                    <div class="form-group">
                        <label for="ifsc_code">IFSC Code</label>
                        <input type="text" class="form-control required-field" id="ifsc_code" name="ifsc_code"
                            placeholder="Enter the IFSC code">
                    </div>
                </div>

                <!-- Total Amount -->
                <div class="form-group">
                    <label for="total_amount">Total Amount to Pay</label>
                    <input type="text" class="form-control" id="total_amount" name="total_amount" value="500.00"
                        readonly>
                </div>

                <!-- Confirm Payment Button (Initially Disabled) -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary" id="submit_button" disabled>Confirm and Proceed to
                        Pay</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        // Show/Hide Payment Sections Based on Selected Method
        $('#payment_method').on('change', function () {
            var selectedMethod = $(this).val();
            $('#credit_card_section').hide();
            $('#paypal_section').hide();
            $('#bank_transfer_section').hide();

            if (selectedMethod === 'credit_card') {
                $('#credit_card_section').show();
            } else if (selectedMethod === 'paypal') {
                $('#paypal_section').show();
            } else if (selectedMethod === 'bank_transfer') {
                $('#bank_transfer_section').show();
            }

            validateForm(); // Validate form when payment method changes
        });

        // Validate Form and Enable/Disable Submit Button
        function validateForm() {
            var isValid = true;

            // Check for the selected payment method and the related fields
            var paymentMethod = $('#payment_method').val();
            if (!paymentMethod) {
                isValid = false;
            }

            // Check if the required fields in the visible section are filled
            $('.required-field:visible').each(function () {
                if ($(this).val().trim() === "") {
                    isValid = false;
                }
            });

            // Enable or disable the submit button based on validation
            if (isValid) {
                $('#submit_button').prop('disabled', false);
            } else {
                $('#submit_button').prop('disabled', true);
            }
        }

        // Trigger form validation on input changes
        $(document).on('input change', '.required-field, #payment_method', function () {
            validateForm();
        });
    </script>
</body>

</html>