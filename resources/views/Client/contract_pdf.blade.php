<!DOCTYPE html>
<html>
<head>
    <title>Rental Agreement Contract</title>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        
        .header h1 {
            font-size: 20px;
            margin: 0;
            color: #000;
        }
        
        .header p {
            font-size: 14px;
            margin: 5px 0 0 0;
            color: #666;
        }
        
        .section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #000;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }
        
        .property-info, .contract-terms, .payment-details {
            margin-bottom: 20px;
        }
        
        .info-row {
            margin-bottom: 8px;
        }
        
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 180px;
        }
        
        .terms-section {
            margin-top: 20px;
        }
        
        .terms-section h4 {
            font-size: 14px;
            font-weight: bold;
            margin: 15px 0 10px 0;
        }
        
        .terms-list {
            margin-left: 20px;
            margin-bottom: 15px;
        }
        
        .terms-list li {
            margin-bottom: 5px;
        }
        
        .signature-section {
            margin-top: 40px;
        }
        
        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #000;
            padding-top: 5px;
            font-weight: bold;
        }
        
        .text-center {
            text-align: center;
        }
        
        .mt-20 {
            margin-top: 20px;
        }
        
        .mt-10 {
            margin-top: 10px;
        }
        
        .bold {
            font-weight: bold;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .signature-container {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        
        .signature-box {
            width: 45%;
        }
        
        .signature-area {
            height: 80px;
            margin-top: 10px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .signature-image {
            max-width: 100%;
            max-height: 70px;
            position: absolute;
            top: 5px;
            left: 5px;
        }
        
        .no-signature {
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>RENTAL AGREEMENT CONTRACT</h1>
            <p>This agreement is made on {{ date('F j, Y') }}</p>
        </div>
        
        <div class="section">
            <div class="section-title">PARTIES INVOLVED</div>
            
            <div class="property-info">
                <div class="info-row">
                    <span class="info-label">Landlord:</span>
                    <span>{{ $application->owner_name ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Contact:</span>
                    <span>{{ $application->owner_email ?? 'N/A' }} / {{ $application->owner_contact ?? 'N/A' }}</span>
                </div>
            </div>
            
            <div class="property-info">
                <div class="info-row">
                    <span class="info-label">Tenant:</span>
                    <span>{{ $application->tenant_name ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Contact:</span>
                    <span>{{ $application->tenant_email ?? 'N/A' }} / {{ $application->tenant_contact ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
        
        <div class="section">
            <div class="section-title">PROPERTY INFORMATION</div>
            
            <div class="property-info">
                <div class="info-row">
                    <span class="info-label">Property Name:</span>
                    <span>{{ $application->property_name ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Location:</span>
                    <span>{{ $application->property_location ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
        
        <div class="section">
            <div class="section-title">CONTRACT TERMS</div>
            
            <div class="contract-terms">
                <div class="info-row">
                    <span class="info-label">Move-in Date:</span>
                    <span>{{ $formatted_move_in_date }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Contract Duration:</span>
                    <span>{{ $application->contract_duration ? $application->contract_duration . ' months' : 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Number of Occupants:</span>
                    <span>{{ $application->number_of_occupants ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
        
        <div class="section">
            <div class="section-title">PAYMENT DETAILS</div>
            
            <div class="payment-details">
                <div class="info-row">
                    <span class="info-label">Monthly Rent:</span>
                    <span class="bold">₱{{ number_format($application->monthly_rent ?? 0, 2) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Security Deposit:</span>
                    <span class="bold">₱{{ number_format($application->monthly_rent ?? 0, 2) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Reservation Fee (15%):</span>
                    <span class="bold">₱{{ number_format(($application->monthly_rent ?? 0) * 0.15, 2) }}</span>
                </div>
                <div class="info-row mt-10">
                    <span class="info-label">Total Amount Paid:</span>
                    <span class="bold">₱{{ number_format((($application->monthly_rent ?? 0) * 2) + (($application->monthly_rent ?? 0) * 0.15), 2) }}</span>
                </div>
            </div>
        </div>
        
        <div class="section">
            <div class="section-title">TERMS AND CONDITIONS</div>
            
            <div class="terms-section">
                <h4>General Terms</h4>
                <p>This agreement is made between the landlord and tenant for the rental of the described property. The tenant agrees to occupy the property for residential purposes only and agrees to maintain the property in a clean and tidy condition. No alterations or improvements may be made without the landlord's written consent. All keys and security devices must be returned upon termination of the lease.</p>
                
                <h4>Payment Terms</h4>
                <p>Rent is due on the 1st day of each month. Late payments will incur a penalty of 5% per month. Security deposit will be refunded within 30 days after move-out, less any deductions. Tenant is responsible for all utilities unless otherwise specified.</p>
                
                <h4>Termination</h4>
                <p>This lease may be terminated by either party with 30 days written notice. Landlord may terminate with immediate notice for non-payment of rent or violation of terms. Tenant may terminate early with 60 days notice and payment of one month's rent as penalty.</p>
            </div>
        </div>
        
        <div class="section signature-section">
            <div class="section-title">SIGNATURES</div>
            
            <div class="signature-container">
                <div class="signature-box">
                    <div class="info-row">
                        <span class="info-label">Tenant Signature:</span>
                    </div>
                    <div class="signature-area">
                        @if(isset($application->tenant_signature) && $application->tenant_signature)
                            @if(isset($application->signature_type) && $application->signature_type === 'draw')
                                <!-- Display drawn signature as image from storage path -->
                                <img src="{{ public_path('storage/' . $application->tenant_signature) }}" class="signature-image" alt="Tenant Signature">
                            @else
                                <!-- Display typed signature -->
                                <div>{{ $application->tenant_signature }}</div>
                            @endif
                        @else
                            <div class="no-signature">No signature provided</div>
                        @endif
                    </div>
                </div>
                
                <div class="signature-box">
                    <div class="info-row">
                        <span class="info-label">Landlord Signature:</span>
                    </div>
                    <div class="signature-area">
                        @if(isset($application->landlord_signature) && $application->landlord_signature)
                            <!-- Display landlord signature as image from storage path -->
                            <img src="{{ public_path('storage/' . ltrim($application->landlord_signature, '/')) }}" class="signature-image" alt="Landlord Signature">
                        @else
                            <div class="no-signature">No signature provided</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>