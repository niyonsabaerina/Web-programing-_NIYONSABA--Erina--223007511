<?php
// Email Notification System for NE Hotel

class EmailNotification {
    private $to;
    private $subject;
    private $message;
    private $headers;
    
    public function __construct() {
        $this->headers = "MIME-Version: 1.0" . "\r\n";
        $this->headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
        $this->headers .= "From: noreply@nehotel.com" . "\r\n";
    }
    
    /**
     * Send booking confirmation email
     */
    public function sendBookingConfirmation($user_email, $fullname, $booking_details) {
        $this->to = $user_email;
        $this->subject = "Booking Confirmation - NE Hotel";
        
        $items_html = "";
        $total = 0;
        foreach ($booking_details['items'] as $item) {
            $item_total = $item['qty'] * $item['price'];
            $total += $item_total;
            $items_html .= "
            <tr>
                <td style='padding:10px; border-bottom:1px solid #ddd;'>" . htmlspecialchars($item['name']) . "</td>
                <td style='padding:10px; border-bottom:1px solid #ddd; text-align:center;'>" . $item['qty'] . "</td>
                <td style='padding:10px; border-bottom:1px solid #ddd; text-align:right;'>\$" . number_format($item['price'], 2) . "</td>
                <td style='padding:10px; border-bottom:1px solid #ddd; text-align:right;'>\$" . number_format($item_total, 2) . "</td>
            </tr>";
        }
        
        $booking_date = isset($booking_details['date']) ? date('F d, Y', strtotime($booking_details['date'])) : 'Not specified';
        
        $this->message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; background: #f9f9f9; padding: 20px; border-radius: 8px; }
                .header { background: #8b6f47; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: white; padding: 20px; }
                .footer { background: #f0f0f0; padding: 15px; text-align: center; color: #666; font-size: 12px; }
                table { width: 100%; border-collapse: collapse; margin: 15px 0; }
                .btn { display: inline-block; background: #8b6f47; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 15px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🏨 NE Hotel</h1>
                    <p>Booking Confirmation</p>
                </div>
                
                <div class='content'>
                    <p>Dear <strong>" . htmlspecialchars($fullname) . "</strong>,</p>
                    
                    <p>Thank you for your booking! Your reservation has been confirmed. Please find the details below:</p>
                    
                    <h3>📋 Booking Details</h3>
                    <p><strong>Booking Date:</strong> " . $booking_date . "</p>
                    <p><strong>Email:</strong> " . htmlspecialchars($user_email) . "</p>
                    
                    <h3>📦 Items Booked</h3>
                    <table>
                        <thead>
                            <tr style='background: #f0f0f0;'>
                                <th style='padding:10px; text-align:left;'>Item</th>
                                <th style='padding:10px; text-align:center;'>Qty</th>
                                <th style='padding:10px; text-align:right;'>Price</th>
                                <th style='padding:10px; text-align:right;'>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            " . $items_html . "
                        </tbody>
                    </table>
                    
                    <h3 style='text-align:right; color:#8b6f47;'>Total: \$" . number_format($total, 2) . "</h3>
                    
                    <p><strong>Status:</strong> <span style='background:#ffc107; padding:5px 10px; border-radius:3px;'>⏳ Pending Payment</span></p>
                    
                    <p>Please complete the payment to confirm your booking. You can pay online through our secure payment gateway.</p>
                    
                    <a href='https://yourhotel.com/pay' class='btn'>💳 Complete Payment</a>
                    
                    <h3>Need Help?</h3>
                    <p>If you have any questions, please feel free to contact us:</p>
                    <p>📧 Email: info@nehotel.com<br>📱 Phone: +250 780 581 260</p>
                    
                    <p style='margin-top:30px; color:#666;'>Thank you for choosing NE Hotel!</p>
                </div>
                
                <div class='footer'>
                    <p>© " . date('Y') . " NE Hotel Kigali. All Rights Reserved.</p>
                    <p>This is an automated email, please do not reply.</p>
                </div>
            </div>
        </body>
        </html>";
        
        return $this->send();
    }
    
    /**
     * Send payment confirmation email
     */
    public function sendPaymentConfirmation($user_email, $fullname, $transaction_id, $amount) {
        $this->to = $user_email;
        $this->subject = "Payment Confirmation - NE Hotel";
        
        $this->message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; background: #f9f9f9; padding: 20px; border-radius: 8px; }
                .header { background: #28a745; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: white; padding: 20px; }
                .footer { background: #f0f0f0; padding: 15px; text-align: center; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>✅ Payment Successful</h1>
                </div>
                
                <div class='content'>
                    <p>Dear <strong>" . htmlspecialchars($fullname) . "</strong>,</p>
                    
                    <p>Thank you! Your payment has been received and processed successfully.</p>
                    
                    <h3>💳 Payment Details</h3>
                    <p><strong>Transaction ID:</strong> " . htmlspecialchars($transaction_id) . "</p>
                    <p><strong>Amount:</strong> \$" . number_format($amount, 2) . "</p>
                    <p><strong>Date:</strong> " . date('F d, Y H:i') . "</p>
                    <p><strong>Status:</strong> <span style='background:#28a745; color:white; padding:5px 10px; border-radius:3px;'>✓ Completed</span></p>
                    
                    <p>Your booking is now confirmed. You will receive a separate email with your invoice and booking details.</p>
                    
                    <h3>What's Next?</h3>
                    <p>Check your profile to view all your bookings and reservations.</p>
                    
                    <p style='margin-top:30px; color:#666;'>If you have any questions, contact us at info@nehotel.com</p>
                </div>
                
                <div class='footer'>
                    <p>© " . date('Y') . " NE Hotel Kigali. All Rights Reserved.</p>
                </div>
            </div>
        </body>
        </html>";
        
        return $this->send();
    }
    
    /**
     * Send invoice email
     */
    public function sendInvoice($user_email, $fullname, $invoice_data, $pdf_attachment = null) {
        $this->to = $user_email;
        $this->subject = "Invoice #" . $invoice_data['invoice_number'] . " - NE Hotel";
        
        $this->message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; background: #f9f9f9; padding: 20px; border-radius: 8px; }
                .header { background: #8b6f47; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: white; padding: 20px; }
                .footer { background: #f0f0f0; padding: 15px; text-align: center; color: #666; font-size: 12px; }
                table { width: 100%; border-collapse: collapse; margin: 15px 0; }
                .summary { background: #f0f0f0; padding: 15px; border-radius: 5px; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>📄 Invoice</h1>
                    <p>Invoice #" . htmlspecialchars($invoice_data['invoice_number']) . "</p>
                </div>
                
                <div class='content'>
                    <p>Dear <strong>" . htmlspecialchars($fullname) . "</strong>,</p>
                    
                    <p>Please find your invoice attached below:</p>
                    
                    <div class='summary'>
                        <p><strong>Subtotal:</strong> \$" . number_format($invoice_data['subtotal'] ?? 0, 2) . "</p>
                        <p><strong>Tax (" . ($invoice_data['tax_rate'] ?? 0) . "%):</strong> \$" . number_format($invoice_data['tax_amount'] ?? 0, 2) . "</p>
                        <p style='color:#d32f2f;'><strong>Discount:</strong> -\$" . number_format($invoice_data['discount_amount'] ?? 0, 2) . "</p>
                        <hr>
                        <h3 style='color:#8b6f47;'>Total: \$" . number_format($invoice_data['total_amount'], 2) . "</h3>
                    </div>
                    
                    <p style='margin-top:20px; color:#666;'>Thank you for your business!</p>
                </div>
                
                <div class='footer'>
                    <p>© " . date('Y') . " NE Hotel Kigali. All Rights Reserved.</p>
                </div>
            </div>
        </body>
        </html>";
        
        return $this->send();
    }
    
    /**
     * Send generic email
     */
    private function send() {
        // Check if mail() function is available
        if (!function_exists('mail')) {
            error_log("Mail function not available. Email data: " . $this->subject);
            return false;
        }
        
        return mail($this->to, $this->subject, $this->message, $this->headers);
    }
    
    /**
     * Alternative: Log emails to database for testing
     */
    public static function logEmail($to, $subject, $message) {
        global $conn;
        $log_query = "INSERT INTO email_logs (to_email, subject, message, sent_at) VALUES (?, ?, ?, NOW())";
        return executeQuery($log_query, [$to, $subject, $message]);
    }
}

?>
