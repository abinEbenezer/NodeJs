<style>
    p {
        padding-left: 30px;
        padding-right: 30px;
    }
    h2{
        padding-left:10px;
        padding-right: 10px;
    }
    h3{
        padding-left: 20PX;
        padding-right: 20PX;
    }
    ul {
        list-style-type: none;
    }
	</style>
<div class="row" style="display: block;text-align: justify;">
	<h5 align="center">Delivery Service Agreement</h5>
	<p align="center">This Delivery Services Agreement is made and executed on <b><?php echo date("j-M-Y");?> (“Effective Date”)</b></p>
	<h5 align="center"><b>By and Between</b></h5>
	<p><b>BusyBees Logistics Solutions Private Limited,</b> a company incorporated under the provisions of the Companies Act, 2013, and having  its  registered  office  at  Building#  B1,  Kumar Cerebrum IT Park, Kalyani Nagar, Pune, Maharashtra - 411014, India (hereinafter referred to as <b>“Company”</b> or <b>“Service Provider”</b>, which expression shall, unless it be repugnant to the context or meaning thereof, be deemed to mean and include its successors-in-interest and permitted assigns) of ONE PART;</p>
	<p align="center"><b>And</b></p> 

<?php
if($profile->companytype == 'Sole Proprietorship')
{
?>
<p>Mr./Ms.<b>&nbsp;&nbsp; <?php echo $profile->kycdoc_name;?></b>&nbsp;&nbsp;S/o/D/o<b>&nbsp;&nbsp;<?php echo $profile->relation;?></b>,&nbsp;&nbsp;,aged about <b><?php echo $profile->age;?></b> years, bearing PAN &nbsp;<b><?php echo $profile->cmp_pan;?></b>, Residing at &nbsp;<b><?php echo $profile->cmp_res_address .' '.$profile->cmp_res_pincode .' '.$profile->cmp_res_city .' '.$profile->cmp_res_state ;?></b>,(hereinafter referred to as the “Customer”, which term shall always means and include his successors, legal heirs, executors, assignee and administrators, etc) of the SECOND PART</p>

<?php
}
elseif($profile->companytype == 'Partnership')
{
?>
<p>M/S &nbsp;<b><?php echo $profile->company_name;?></b>&nbsp;, a Partnership firm registered under Partnership Act 1932 and having its principal office at <b><?php echo $profile->cmp_address .' '.$profile->cmp_city .' '.$profile->cmp_state .' '.$profile->cmp_pincode;?></b>, duly represented by its Partner Ms./Ms.<b><?php echo $profile->partner_name;?></b> S/o/D/o <b><?php echo $profile->partner_relation;?></b> aged about <b><?php echo $profile->partner_age;?></b> Residing at <b><?php echo $profile->partner_address;?></b> (hereinafter referred to as the “Customer”, which term shall always mean and include his successors, legal heirs, executors, permitted assignee and administrators, etc.) of the SECOND PART.</p>
<?php
}
elseif($profile->companytype == 'Limited Liability Partnership')
{
?>
<p>M/S &nbsp;<b><?php echo $profile->company_name;?></b>&nbsp;, a Limited Liability Partnership registered under Limited Liability Partnership Act 2008 bearing LLP-IN <b><?php echo $profile->llp_insignatory_name;?></b> and having its registered office at <b><?php echo $profile->cmp_address .' '.$profile->cmp_city .' '.$profile->cmp_state .' '.$profile->cmp_pincode;?></b>, duly represented by its Authorized Signatory <b><?php echo $profile->llp_signatory_name;?></b> (hereinafter referred to as the “Customer”, which term shall always mean and include his successors, legal heirs, executors, permitted assignee and administrators, etc.) of the SECOND PART.</p>
<?php
}
else
{
?>
<p>M/S &nbsp;<b><?php echo $profile->company_name;?></b>&nbsp;, a company registered under Companies Act 1956/2013 bearing CIN <b><?php echo $profile->cin;?></b> and having its registered office at <b><?php echo $profile->cmp_address .' '.$profile->cmp_city .' '.$profile->cmp_state .' '.$profile->cmp_pincode;?></b>, duly represented by its Authorized Signatory <b><?php echo $profile->signatory_name;?></b> (hereinafter referred to as the “Customer” which term shall always mean and include his successors-in-interest, legal heirs, executors, permitted assignee and administrators, etc.) of the SECOND PART</p>

<?php
}
?>
<p>This Agreement comes into effect when the Customer register for use of the Service Provider’s services or sign an application for utilizing services of the Service Provider. By Registering or signing with the Service Provider, the Customer signifies absolute and unconditional consent to all the provisions of this Agreement in its entirety.</p>

<p>This Agreement constitutes a legally binding Agreement between the Customer and the Service Provider. The Customer(s) is/are advised to read this Agreement carefully. If the customer(s) is/are not in agreement with any of the terms and conditions, the Customer(s) should not use the service contemplated under this Agreement and should notify the same to the Service Provider.</p>

<p>The <b>Service Provider</b> and the <b>Customer</b> shall hereinafter collectively be referred to as “Parties” and individually as “Party”.</p>

<p align="center">WHEREAS</p>

<ul>
	<li>
	<p>a. The Service Provider is engaged in the business of providing logistics services to its clients, through its platform, it enables the Customer(s) to ship shipments to multiple locations provided on the Service Provider’s portal/platform.</p>
	<p>b. The Service Provider has represented to the Customer that it has the relevant expertise, personnel, and skills required to meet the logistic requirements of Customer.</p>
	<p>c. The Customer is desirous of engaging with the Service Provider and availing the Services (as defined below), being provided.</p>
	<p>d. The Parties are desirous of entering into this Agreement to record the terms of their engagement.</p>
	</li>
</ul>

<p>
NOW THEREFORE, in consideration of the mutual covenants and agreements set forth in this Agreement and for other good and valuable consideration, the sufficiency of which is acknowledged by the Parties, the Parties hereby AGREE to be bound as follows:
</p>

<p><b>1.DEFINITIONS AND INTERPRETATION</b></p>

<ul>
	<li>
		<p>i. In this Agreement, including in the Recitals hereof, the following words, expressions and abbreviations shall have the following meanings, unless the context otherwise requires:</p>
		<ul>
			<li>
				<p>a. <b>“Agreement”</b> shall mean this Delivery Service Agreement and any Annexures  hereto, whether attached or incorporated by reference;</p>
			</li>
			<li>
				<p>b. <b>“Applicable Law”</b> shall mean any statute, law, regulation, ordinance, rule, judgment, notification, rule of common law, order, decree, bye-law, government approval, directive, guideline,  requirement  or  other  governmental  restriction, or any similar form of decision of, or determination by, or any interpretation, policy or administration, having the force of law of any of the foregoing, by any Authority having jurisdiction over the matter in question, whether in effect as of the date of this Agreement or thereafter;</p>
			</li>
			<li>
				<p>c. <b>“Authority”</b> shall mean any national, state, provincial, local or similar government, governmental, regulatory or administrative authority, branch, agency, any statutory body or commission or any non-governmental regulatory or administrative authority, body or other organization to the extent that the rules, regulations and standards, requirements, procedures or orders of such authority, body or other organization that have the force of Applicable Law or any court, tribunal, arbitral or judicial body, or any stock exchange of the India or any other country;</p>
			</li>
			<li>
				<p>d. <b>“Confidential Information”</b> shall mean, with respect to each of the Party, information including but not limited to, the business, customers, suppliers, services, products, affairs, performance, marketing plans and finances of each Party, which for the time being is confidential or treated by the     Party as such, trade secrets (including technical data and know-how) relating to the business, suppliers, clients or the Customers;</p>
			</li>
			<li>
				<p>e. <b>“Force Majeure”</b> means an act of god, war, civil disturbance, strike, lockout, act of terrorism, flood, fire, explosion or legislation or restriction by any government or other authority, pandemic or any other similar circumstance beyond the control of any Party, which has the effect of wholly or partially suspending the obligations hereunder, of the Party concerned during the continuance and to the extent of such prevention, interruption or hindrance;</p>
			</li>
			<li>
				<p>f. <b>“Intellectual Property”</b> or <b>“Intellectual  Property  Rights”</b> shall  mean  any  and all trademarks and services marks (whether or not registered), copyrights, design rights (whether or not registered), moral rights, patents, performance rights, database rights, internet, WAP and other new media rights, names, logos and codes, publicity rights, and any and all other intellectual property and proprietary rights of any nature whatsoever that subsist, or may subsist, or be capable of registration, in each case in relation to the  Services  or  any  part thereof and which exist, or may exist, in any jurisdiction in the territory;</p>
			</li>
		</ul>
	</li>
</ul>


<ul>
	<li>
		<p>ii. Interpretation</p>
		<ul>
			<li>
				<p>a. Headings are used for convenience only and shall not affect the interpretation of Agreement.</p>
			</li>
			<li>
				<p>b. References to this Agreement shall be deemed to include any amendments or modifications to this Agreement, as the case may be.</p>
			</li>
			<li>
				<p>c. Unless the context specifies otherwise, reference to the singular includes a reference to the plural and vice versa, and reference to any gender includes a reference to all other gender.</p>
			</li>
			<li>
				<p>d. Reference to statutory provisions shall be construed as meaning and including references also to any amendment or re-enactment (whether before or after the date of this Agreement), for the time being in force, all statutory instruments or orders made pursuant to a statutory provision and any statutory provisions of which these statutory provisions are a consolidation, re- enactment or modification.</p>
			</li>
			<li>
				<p>e. In addition to the terms defined in this Clause 1, certain other terms are defined elsewhere in this Agreement and whenever such terms are used in this Agreement, they shall have their respective defined meanings, unless the context expressly or by necessary implication otherwise requires. Provided that in the absence of a definition being provided for a term, word or phrase used in this Agreement, no meaning shall be assigned to such term, word, phrase which derogates or detracts from, in any way, the intent of this Agreement.</p>
			</li>
		</ul>
	</li>
</ul>

<p><b>2. SERVICES BEING PROVIDED BY THE SERVICE PROVIDER TO THE CUSTOMER</b></p>

<ul>
	<li>
	<p>a. With effect from the Effective Date, the Customer hereby appoints the Service Provider, to provide to the Customer, logistics solutions (“Service”). The Service Provider hereby agrees to provide the Service in accordance with the terms and conditions of this Agreement.</p>
	</li>
	<li>
	<p>b. In order to avail the Service being provided by the Service Provider, the Customer is required to create an account, by providing all the relevant, true, accurate, current and complete details, as detailed in Service Provider’s Platform. The Customer shall also be required to create its user ID and password to access the account at Service Provider’s portal.</p>
	</li>
	<li>
	<p>c. The Customer hereby agrees that it shall be responsible for maintaining the confidentiality of its User ID and password. The Customer shall be responsible for all the activities that occur in its account</p>
	</li>
	<li>
	<p>d. The Customer shall be required to place a request for its logistics requirement, on the Service Provider’s platform/portal. The customer shall place a request only after recharging its account by minimum amount mentioned in the Service Provider’s portal for placing request. Upon placing a request at the Service Provider’s platform, the Service Provider shall assign the same to its personnel, who shall pick up the shipment from the location provided by the Customer.</p>
	</li>
	<li>
	<p>e. The Customer shall be required to clearly provide the details of the consignment, including but not limited to consignment details, consignee details, return address/ shipping address, amount of money to be collected in case of cash on delivery (“COD”) shipments etc.</p>
	</li>
	<li>
	<p>f. The duly packaged consignment shall be handed over to the Service Provider by the Customer or the consignee, along with the afore-mentioned details on the packaging.</p>
	</li>
	<li>
	<p>g. In case of COD consignments, the Service Provider shall collect the amount of money from the consignee, as per the instructions provided by the Customer. The Service Provider shall remit such money to the account of the Customer, after the same being collected from the consignee. The Service Provider shall remit the same to the Customer’s bank account (provided the Customer is on Service Provider’s Platform) twice a week on T+4 basis.</p>
	</li>
	<li>
	<p>h. The Customer shall be required to raise any concerns/queries, (i) with respect to a lost consignment, within 30(thirty)days from sending the consignment; and (ii) with respect to any damage, default, or any other concerns with respect to the consignment, within a period of 48 hours from delivery/ reverse delivery of the consignment subject to Clause 5(e).</p>
	</li>
	<li>
	<p>i. The Customer shall be provided with a tracking number by the Service Provider for the consignment. The Customer can track the consignment, on a real-time basis using the tracking number provided.</p>
	</li>
	<li>
	<p>j. The Customer agrees and acknowledges that it shall be responsible for paying all duties, taxes, any other charge/levy that may be levied on consignment under Applicable Law.</p>
	</li>
	<li>
	<p>k. In consideration of the Services rendered by Service Provider, the Customer agrees to pay to the Service Provider, the Consideration specified in this Agreement or on Service Provider’s platform.</p>
	</li>
	<li>
	<p>l. Refund of wallet amount: In case Customer claims refund of wallet amount, the Services Provider shall refund the same after deducting 2% of balance wallet amount or Rs. 100/-, whichever is higher along with applicable taxes.</p>
	</li>
	<li>
	<p>m. If a customer creates multiple login with same PAN/GSTIN/Aadhar no./Bank account details etc. and one of the login has negative wallet balance due to weight discrepancy or RTO shipments or any other reason, in such case Service Provider shall have the right to adjust the balance from wallet balance and/or COD amount of another login without giving any prior oral or written notice.</p>
	</li>
</ul>

<p><b>3. FEES</b></p>

<ul>
	<li>
	<p>a. The Customer hereby agrees that the applicable shipping base rate will be charged as per the current prevailing rate and plan (Bronze, Silver, Gold and Platinum) selected by the Customer which will be sent to the Customer at the beginning of the month or be updated on the Service Provider’s platform.</p>
	</li>
	<li>
	<p>b. The Service Provider shall charge fixed service charge percent (%) over and above the shipping base rate. The applicable service charge shall be mentioned in the Service Provider’s Platform.</p>
	</li>
	<li>
	<p>c. Other applicable charges over and above the shipping base rates shall include the following: (i)COD charges, (ii) Fuel Surcharge, (iii) convenience charges on recharge, if any and fees are as mentioned in the Service Provider’s Platform.</p>
	</li>
	<li>
	<p>d. Any changes in the base rate mentioned shall be informed to the Customer updated on the Service Provider’s platform.</p>
	</li>
	<li>
	<p>e. The Customer shall make the payment of Good and Service tax and other taxes as per their applicability.</p>
	</li>
	<li>
	<p>f. Actual weight (dead weight) or volumetric weight whichever is higher, shall be taken for calculating the Freight. Volumetric weight will be charged on LXBXH/5000 (in cms). The weights shall be round off to next (0.500gm/1Kg as stated in the platform) for the purpose of calculation. Further, in case of any weight discrepancy, Customer shall raise the dispute within 7 days of Service Provider’s uploading weight in the Service Provider’s Platform/portal and Customer shall provide the valid evidence including but not limited to proof of weight, photos of shipments etc. against the same, if no discrepancy is raised then post the aforesaid timelines the Service Provider’s weight shall be treated as final and freight against extra weight will be deducted from wallet amount or COD balance, as may be applicable.</p>
	</li>
	<li>
	<p>g. Further, upon of discrepancy from Customer, Service Provider shall respond to the discrepancy raised, and the Customer shall provide its response within 7 days of receipt of Service Provider’s remark. In case of no reply from customer against the same, the weights uploaded by the Service Provider shall be treated as final and freight against extra weight will be deducted from wallet amount or COD balance and no further escalations will be entertained for the respective AWB/Product.</p>
	</li>
</ul>

<p><b>4. TERMS OF PAYMENT:</b></p>

<ul>
	<li>
	<p>a. The Service Provider shall issue an invoice to the Customer at the start of each calendar month for the Services that have been rendered in previous month in accordance with the terms of this Agreement.</p>
	</li>
	<li>
	<p>b. Service Provider shall adjust the fees (Forward, RTO, Reverse charges and any other fees related to services provided) and taxes paid on behalf of the Customer against the cash collected from the consignee/customer and shall remit the remaining cash after adjusting as per agreed timelines.</p>
	</li>
	<li>
	<p>c. It will be the responsibility of the Customer to verify the invoices and inform the Service Provider within 5 (five) days in case of any disputes regarding the contents of the invoice.</p>
	</li>
	<li>
	<p>d. For any claims by the Customer like wrong freight being applied, Cash on Delivery missing, pilferage, in transit damage, the signed copy of the manifest sheet of the pickup against which the Service Provider has received the shipment has to be submitted along with the claim request. Without the signed manifest the request shall not be considered valid.</p>
	</li>
</ul>
	<p><b>5. RETURNS/RTO of THE PRODUCTS</b></p> 
	<ul>
		<li>
		<p>a. Consignment/shipments which are not accepted by the consignee for any reason whatsoever shall be returned to the Customer at the location(s) as specified by the Customer. The Customer shall ensure that such consignment are accepted at the location(s) specified by the Customer.  The Service Provider shall share the Airway bill number against which the shipment returned to the Customer.</p>
		</li>
		<li>
		<p>b. RTO (return to origin) charges would be same as the agreed shipping rates.</p>
		</li>
		<li>
		<p>c. In case of non-acceptance of the RTO shipment by the Customer at agreed location, the Service Provider reserves the right to levy suitable demurrage charges for extended storage of such products for any period exceeding 7 (seven) days from initiation of the RTO and up to 45 (Forty-Five) days from such date. In case of non- acceptance of the Products beyond 45 (forty-five) days, the Service Provider shall have the right to dispose such consignment/shipments and the Customer will forfeit all claims in this regard towards the Service Provider.</p>
		</li>
		<li>
		<p>d. In case of non-delivery of RTO shipment at Customer’s location, it is the responsibility of the Customer to intimate the same to the Service Provider within 45 days of shipment being handed over to the Service Provider.</p>
		</li>
		<li>
		<p>e. In event of RTO (Return to origin), Claims are tenable in case visible external damage is detected at the time of delivery, the Customer shall have to raise query (discrepancies) and write comments in the POD at the time of warehouse handover by the Service Provider. Query if raised afterwards, Service Provider shall not be held liable for any debit on account of same. Further, if outer packaging is intact properly and product is damaged inside then Service provider shall not be held responsible for any damage.</p>
		</li>
	</ul>
	<p><b>6. REVERSE PICKUPS:</b></p>
	<ul>
		<li>
		<p>a. <b>“Reverse Pickup”</b> means collection of the products by Service Provider from the end customer’s address as specified by the Customer and the delivery of such products at a location mutually agreed between the Parties.</p>
		</li>
		<li>
		<p>b. Reverse pick-up requested by the Customer shall be charged as per the rates mentioned in the platform.<p>
		</li>
		<li>
		<p>c. The Service Provider shall not be responsible for verifying the contents of the products handed over by the end customer to it delivery Personnel. The packaging of such products shall also be the sole responsibility of the end customer. The packaging should be good enough to ensure no damage in transit. The sole responsibility of the contents of the packed consignment shall lie with the end customer. The Service Provider shall be, in no way, responsible for any shortage or damage of such consignments unless the same is caused solely due to the gross negligence of the Service Provider.</p>
		</li>
	</ul>



	<p><b>7. REPRESENTATIONS, WARRANTIES AND COVENNANTS</b></p> 
	<ul>
		<li>
			<p>a. The Service Provider hereby represents, warrants and covenants to the Customer that:</p>
			<ul>
				<li>
					<p>i. it is a validly incorporated business entity;</p>
				</li>
				<li>
					<p>ii. it has the facilities, and resources required to discharge and shall discharge the Services in a timely and efficient manner; or</p>
				</li>
				<li>
					<p>iii. this Agreement does not conflict with any of its existing contracts.</p>
				</li>
			</ul>
		</li>
		<li>
			<p>b. The Customer hereby represents, warrants and covenants to the Service Provider that:</p>
			<ul>
				<li>
					<p>i. it is a validly incorporated business entity or is legally competent to contract, as applicable;</p>
				</li>
				<li>
					<p>ii. it shall use the Services being provided by the Service Provider only for lawful purposes;</p>
				</li>
				<li>
					<p>iii.	it shall at all times, abide by the terms and conditions mentioned in this Agreement;</p>
				</li>
				<li>
					<p>iv. it shall fulfill all the obligations as mentioned in this Agreement;</p>
				</li>
				<li>
					<p>v. it agrees and acknowledges that the Service Provider shall not be liable for any loss/ damage/ or destruction/ delay in delivery/ pick up of the consignment, unless otherwise agreed.</p>
				</li>
			</ul>
		</li>
		<li>
			<p>c. Each Party represents and warrants to the other Party that:</p>
			<ul>
				<li>
					<p>i. it has all necessary rights, powers, and authority to enter into and perform this Agreement; and</p>
				</li>
				<li>
					<p>ii. the execution and performance of this Agreement by it shall not violate any applicable law and shall not breach any agreement, covenant, court order, judgment or decree to which such party or by which it is bound.</p>
				</li>	
			</ul>
		</li>
	</ul>
	<p><b>8. COMPLIANCE WITH LAWS.</b></p> 
	<ul>
		<li>
			<p>Each Party shall at all times (a) strictly comply with all Applicable Law, now or hereafter in effect, relating to its performance of this Agreement; (b) pay all fees and other charges required by such Applicable Law; and (c) maintain in full force and effect all licenses, permits, authorizations, registrations and qualification from any Authority to the extent necessary to perform its obligations hereunder.</p>
		</li>
	</ul>

	<p><b>9. OBLIGATIONS OF THE MERCHANT</b></p> 
	<ul>
		<li>
		<p>a. The Customer shall be responsible for proper and tamper proof and damage proof packing of the products.</p>
		</li>
		<li>
		<p>b. The Customer shall be ready with the packed order when the courier person comes to receive the shipment, all pick-ups should be logged before the cut off time as directed by the Customer support team of the Service Provider, and no pick up beyond the cut-off time shall be possible. The Customer agrees that they shall contact the Service Provider personnel for the pickup arrangements.</p>
		</li>
		<li>
		<p>c. The Customer shall collect receipt(s) of the signed copy of the shipping manifest; it is the proof of handover of shipment to the courier companies.</p>
		</li>
		<li>
		<p>d. The Customer shall strictly only use the automated system for generating the pickup and move the shipment only on the AWB number generated from the Service Provider administration panel provided during signup by the Customer for shipping services. If the Customer moves the shipment through the physical shipping docket or physical airway bill number a penalty of INR. 1000/- (Indian Rupees One Thousand only) shall be charged per airway bill number issued.</p>
		</li>
		<li>
		<p>e. The Customer should properly paste and insert the GST Compliant invoice, in and on the package.</p>
		</li>
		<li>
		<p>f. The Customer undertakes to fully indemnify the Service Provider in case of any breach of security  procedures by the Customer (s), the Customer’s employees or its vendors.</p>
		</li>
		<li>
		<p>g. The Customer shall not book / handover or allows to be handed over any Product which is banned, restricted, illegal, prohibited, stolen, infringing of any third party rights, liquid materials, hazardous or dangerous or in breach of any tax laws or contains any cash, jewellery (excluding artificial jewellery), gold, silver, diamond, platinum, precious metals, precious stones, currency, bullion, letters and financial and security instruments and Service Provider shall not be liable for the Delivery of any such Products. Without prejudice to the generality of the aforesaid, an indicative list of the banned or prohibited Products is given in Annexure A. In the event Customer handover or provides the afore-said Products to the Service Provider then Service Provider shall not be responsible and liable for any loss, damage, theft, or misappropriation of such Products even if Service Provider or Delivery Personnel has the knowledge of the same and even if such loss, damage, theft or misappropriation is caused due to any reason attributable to Service Provider or Delivery Personnel. In case any restrictive/banned/prohibited item is found in the shipment handover to Service Provider or Delivery Personnel by the Customer then Customer is solely liable to pay any penalty/tax levied by any statutory authority/ airlines/Railways/ RTOs. Service Provider will share duly paid challan with the Customer.</p>
		</li>
		<li>
		<p>n. Said To Contain Basis & Inspection: It is expressly understood by and between the Parties that all Products agreed to be delivered by Service Provider are on “SAID TO CONTAIN BASIS” i.e. Service Provider shall be under no obligation and is not expected to verify the description and contents of the Products declared by the Customer on the docket and as such, the Customer shall undertake and ensure to make proper, true, fair, correct and factual declaration on the docket regarding description and value of Products while booking the shipment. In case the product description is incorrect, the Service Provider shall not process the claim(s) against loss/damage against the product and no refund will be given to Customer.</p>
		</li>
		<li>
		<p>h. Customer is responsible for providing documents required under the Applicable laws for carrying the shipment from Customer pick location to designated location of delivery. In case of any detention due to unavailability of requirement documents, Customer is liable to pay the tax/penalty to the respective government authorities or reimburse Service Provider in case paid on behalf of the Customer. Service Provider will not be liable for any such taxes/penalty levied for any non- compliance on the Part of the Customer.</p>
		</li>
		<li>
		<p>i. In accordance with applicable laws including but not limited to GST laws, the Customer shall be solely responsible to obtain and verify documents such as E-waybills, delivery challans etc. as required for transportation of goods from one place to another, and Service Provider shall not be responsible for any loss , damage and penalty arising due to confiscation of goods by governmental agencies on account of lack of proper documentation, misdeclaration, etc  Also, Customer shall provide GST Compliant invoices along with the shipment as per Applicable Law. In case any penalty levied on Service Provider for any non-compliance related to invoices/ delivery challan, Customer shall be liable to indemnify the Service Provider on actuals basis.</p>
		</li>
		<li>
		<p>j. The Customer understands, agrees and acknowledges that the Service Provider is a mere Bailee of the Products, cash and is not an insurer of the same. The Customer hereby expressly and specifically waives all its rights and claims against the Service Provider arising out of or in relation to the principles of insurance.</p>
		</li>
	</ul>
	<p><b>10. INTELLECTUAL PROPERTY RIGHTS</b></p>
	<ul>
		<li>
		<p>a. The Customer acknowledges that the Service Provider is, and shall be the sole owner of all Intellectual Property Rights in and to any solutions and/or products that have been developed by the Service Provider, so as to enable it to render Services to the Customer.</p>
		</li>
		<li>
		<p>b. Both the Parties acknowledge that any Intellectual Property Rights already owned by the other Party shall remain the sole property of such other Party.</p>
		</li>
	</ul>
	<p><b>11. CONFIDENTIALITY</b></p>
	<ul>
		<li>
		<p>a. Each Party may be given access to Confidential Information from the other Party in order to perform its obligations under this Agreement. The Parties undertake not to use any such Confidential Information, other than for purposes related to this Agreement, and shall use their best efforts to keep confidential and not disclose to any third party save and except on a ‘need- to-know’ basis any Confidential Information of the other Party.</p>
		</li>
		<li>
			<p>b. The provisions of this Clause shall not apply to Confidential Information which:</p>
			<ul>
				<li>
					<p>
					i.	is or becomes part of the public domain without breach of this Agreement by a Party;
					</p>
				</li>
				<li>
					<p>
					ii.	is lawfully in the possession of a Party and subject to an existing agreement between the Parties;
					</p>
				</li>
				<li>
					<p>
					iii. is received from a third party who lawfully acquired such information without restriction, and without a breach of this Agreement by a Party; and/or
					</p>
				</li>
				<li>
					<p>
					iv.	is released pursuant to a binding court order or governmental regulation, provided that the Party delivers a copy of such order or action to the other Party.
					</p>
				</li>
			</ul>
		</li>
		<li>
			<p>c.	Return of Confidential Information, If the Agreement terminates, the disclosing Party may by notice require the recipient Party to promptly return all Confidential information.</p>
			<ul>
				<li>
					<p>
					i.	return all documents containing Confidential Information which have been provided by or on behalf of the Party demanding the return of Confidential Information; and
					</p>
				</li>
				<li>
					<p>
					ii.	Destroy any copies of such documents and any document containing or made from or with reference to the Confidential Information and take all reasonable steps to expunge all Confidential Information from any computer, word processor or other device containing Confidential Information.
					</p>
				</li>
			</ul>
		</li>
	</ul>
	<p><b>12. INDEMNIFICATION</b></p>
	<ul>
		<li>
			<p>The Customer shall defend, hold harmless, indemnify, and keep indemnified and harmless Service Provider, Delivery Personnel, Service Provider’s directors, employees, contractors and agents (“Indemnified Parties”) from and against all suits, investigations, enforcements, actions, fines, penalties, fees, interests, losses, damages and costs (including reasonable attorney fees) incurred or suffered by Service Provider, directly or indirectly, arising out of, relating to or resulting from any of the following:</p>
			<ul>
				<li>
				<p>i. any non-fulfilment, non-performance or breach of any covenant/terms/conditions/applicable laws contained in this Agreement by the Customer and/or in any other document delivered by or on behalf of the Customer pursuant to this Agreement;</p>
				</li>
				<li>
				<p>ii. any governmental action, claim, proceeding initiated against Service Provider in relation to the activities provided under this Agreement;</p>
				</li>
				<li>
				<p>iii.	any third-party claim initiated against Service Provider in relation to the services and/or terms and conditions provided under this Agreement;</p>
				</li>
				<li>
				<p>iv. any Loss suffered or incurred by Service Provider as a result of any action or inaction by the Customer or any person acting for an on behalf of the Customer;</p>
				</li>
				<li>
				<p>v. all costs and expenses that may be required to be incurred by the Indemnified Parties in relation to instituting and/or defending any claims or Proceedings, etc. in relation to any of the matters specified in sub-Clauses above.</p>
				</li>
			</ul>
		</li>
	</ul>
	<p><b>13. SEVERABILITY</b></p>
	<ul>
		<li>
		<p>The invalidity or unenforceability of any provision in this Agreement shall in no way affect the validity or enforceability of any other provision herein. In the event of the invalidity or unenforceability of any provision of this Agreement, the Parties will immediately negotiate in good faith to replace such a provision with another, which is not prohibited or unenforceable and has, as far as possible, the same legal and commercial effect as that which it replaces.</p>
		</li>
	</ul>
	<p><b>14. LIMITATION OF LIABILITY AND DISCLAIMERS:</b></p>
	<ul>
		<li>
		<p>a. Under no circumstances shall the Service Provider be liable to the Customer, or any other person or entity for an amount of damages under this Agreement in excess of the amount of Consideration paid or payable by the Customer in the 1 (one) month period, preceding the date on which the claim of action first arose.</p>
		</li>
		<li>
		<p>b. UNDER NO CIRCUMSTANCES WILL SERVICE PROVIDER, DELIVERY PERSONNEL OR ANY DIRECTOR, OFFICER, EMPLOYEE, AGENT OR CONTRACTOR OF SERVICE PROVIDER BE LIABLE TO THE CUSTOMER FOR INDIRECT, INCIDENTAL, CONSEQUENTIAL, SPECIAL OR EXEMPLARY LOSSES OR PUNITIVE DAMAGES ARISING FROM THE AGREEMENT, UNDER TORT, COMMON LAW OR UNDER PUBLIC POLICY, EVEN IF CUSTOMER  HAS BEEN ADVISED OF THE POSSIBILITY OF SUCH DAMAGES, SUCH AS, BUT NOT LIMITED TO, LOSS OF REVENUE, LOSS OF GOODWILL OR ANTICIPATED PROFITS OR LOST BUSINESS AND BE LIABLE FOR ANY LOSS OF DATA OR ANY INTERRUPTION OF ANY CUSTOMER PROPERTY DUE TO ANY CAUSE.THE PARTIES AGREE THAT THE FOREGOING REPRESENTS A FAIR ALLOCATION OF RISKS BETWEEN THE PARTIES AND IT IS AN ESSENTIAL ELEMENT FOR PARTIES TO ENTER INTO THIS AGREEMENT.</p>
		</li>
		<li>
		<p>c. The Customer agrees and acknowledges that the use of the Services, is at its sole risk and that the Services are provided "AS IS".</p>
		</li>
		<li>
		<p>d. The Service Provider does not provide or make any representation, warranty, or guaranty, express or implied about the Services. The Service Provider does not verify any content or information/ details provided by the Customer, and to the fullest extent permitted by Applicable Law, the Service Provider disclaims all liability arising out of the Customer’s use of the Services.</p>
		</li>
		<li>
			<p>e. LIABILITY for “LOSS or Damage”:</p>
			<ul>
				<li>
					<p>The liability of Service Provider for any loss or damage shall be limited as herein under, per shipment/Airway bill:</p>
					<li>
						<p><b>1. Forward Pickup</b></p>
					</li>
					<li>
						<p>i. For Domestic carriage of shipments where shipments are not insured, the maximum liability is limited to Rs.2,000/- in case of forward pick up.  In case the product value is below Rs.2,000/-, Service provider shall be liable for Actual Value (cost price without mark-up/declared value/invoice value whichever is lower) of the shipment. All claims under this clause shall be notified by the Customer within 30 (thirty) days from the date of such damage or loss or theft.</p>
					</li>
					<li>
						<p>ii. In case shipment value is above Rs.2,000/-, Service provider shall issue COF (Certificate of Facts) after receiving a written notification from the Customer for issue of COF within 90 days from the date of shipping and Service Provider will not be liable for any cash debits. For the purpose of liability under this clause Shipment value shall be lower of cost price without mark-up /declared value/invoice value.</p>
					</li>
					<li>
						<p>iii.	Further, the Service Provider shall not be liable for any cash debits in case of damage to liquid or fragile shipments during transit.</p>
					</li>
					<li>
						<p><b>2. Reverse Pick-Up</b></p>
					</li>
					<li>
						<p>i. With Quality Check (for loss and damage): For Domestic carriage of shipments where shipments are not insured, the maximum liability is limited to Rs. 2,000/, in case of reverse pickups.  The Customer shall also include the price of every Product, along with the weight in the manifest shared with the Service Provider.  In cases where the Customer fails to provide the value of the Return shipment in the manifest shared with the Service Provider, the maximum liability of the Service Provider shall be Rs. 500 or 50% of the Product value, whichever is lower. Product value here is the invoice value. All claims under this clause shall be notified by the Customer within 30 (thirty) days from the date of such damage or loss or theft.</p>
					</li>
					<li>
						<p>ii.	Without Quality Check (for loss only): For Domestic carriage of shipments where shipments are not insured, the maximum liability is limited to Rs. 1,000/, in case of reverse pickups.  The Customer shall also include the price of every Product, along with the weight in the manifest shared with the Service Provider.  In cases where the Customer fails to provide the value of the Return shipment in the manifest shared with the Service Provider, the maximum liability of the Service Provider shall be Rs. 500 or 50% of the Product value, whichever is lower. Product value here is the invoice value. All claims under this clause shall be notified by the Customer within 30 (thirty) days from the date of such damage or loss or theft.</p>
					</li>
					<li>
						<p>iii.	For shipments insured by Customer, Service Provider may at the request of the Customer, issue Loss/Damage/Shortage certificate within 90 days from the date of shipping. All claims must be notified to Service Provider in writing failing which the Customer forfeits and waves its rights for such claim.</p>
					</li>
					<li>
						<p>iv. The Service Provider shall not be liable for any cash debits in case of damage to liquid or fragile shipments during transit.</p>
					</li>
					<li>
						<p><b>3. Document Delivery</b></p>
					</li>
					<li>
						<p>For Domestic carriage of shipments where shipments are not insured, the maximum liability is limited to Rs. 100/- in case of documents.</p>
					</li>
					<li>
						<p>4. Any claims by the Customer should be submitted along with the copy of the signed shipping manifest. It is agreed that all processed claims against loss and damage of shipments as stated above, shall be credited to wallet balance to the Customer. The Service Provider shall not make any direct refund to the bank account of the Customer.</p>
					</li>
					<li>
						<p>5. The Service Provider shall issue credit note against lost/damage product(s) within 30 (thirty) days of communication by Customer to the Service Provider or after confirming by the Service Provider the status of shipment as lost or damage, whichever is later.</p>
					</li>
				</li>
			</ul>
		</li>
	</ul>
	<p><b>15. TERM AND TERMINATION</b></p>
	<ul>
		<li>
			<p>a. This Agreement will remain in full force and effect while the Customer is a availing  any of the Services in any form or capacity.</p>
		</li>
		<li>
			<p>b. Either Party shall have the right to terminate this Agreement by giving written notice to the other in the event that:</p>
			<ul>
				<li>
					<p>i. the other Party has committed a breach of any of its obligations hereunder which cannot be remedied; or</p>
				</li>
				<li>
					<p>ii. the other Party has committed a material or repeated breach of any of its obligations hereunder and has failed to remedy such breach (if the same is capable of remedy) within thirty (30) days of being required by written notice so to do.<p>
				</li>
			</ul>
		</li>
		<li>
			<p>c. Either Party’s right to terminate this Agreement shall be without prejudice to the other rights and remedies it may have under Applicable Law.</p>
		</li>
		<li>
			<p>d. Either Party may terminate this Agreement for convenience, by giving a prior written notice of 30 days, to the other Party</p>
		</li>
	</ul>
	<p><b>16. CONSEQUENCES OF TERMINATION</b></p>
	<ul>
		<li>
		<p>a. Upon termination of this Agreement, any rights or authority granted by either Party to the other Party shall terminate with immediate effect and all payments accrued before or on the effective date of termination will become immediately due and payable. The Service Provider shall not be liable to the Customer or any third party for any termination of the  Customer access to the Services.</p>
		</li>
		<li>
		<p>b. The accrued rights of the Parties as at termination, or the continuation after termination of any provision expressly stated to survive or implicitly surviving termination, shall not be affected or prejudiced in any manner.</p>
		</li>
		<li>
		<p>c. All the Confidential Information exchanged between the Parties during the Term of this Agreement, shall be either returned to the disclosing party or destroyed by the receiving party within a period of five (5) days from the date of termination.</p>
		</li>
		<li>
		<p>d. Once temporarily suspended, indefinitely suspended or terminated, the Customer may not continue to use the Services under the same account, a different account or re-register under a new account, unless explicitly permitted by the Service Provider.</p>
		</li>
	</ul>
	<p><b>17. Governing Laws and Dispute Resolution</b></p>
	<ul>
		<li>
		<p>i. In case of dispute between the parties, the Customer hereby agrees to negotiate in good faith to resolve any dispute between them regarding this Agreement. If the negotiations do not resolve the dispute to the reasonable satisfaction of the parties, then each party shall nominate a person with respectable professional standing and unimpeachable conduct as its representative. These representatives shall, within 30 (thirty) days of a written request by either party to call such a meeting, meet in person and shall attempt in good faith to resolve the dispute.</p>
		</li>
		<li>
		<p>ii. Upon the parties being unable to appoint the representatives as aforesaid, or if the disputes cannot be resolved by such persons in such meeting as aforesaid, in such event, the disputes or differences shall be submitted to final and binding arbitration at the request of either of the parties upon written notice to that effect to the other. The disputes or differences shall be resolved by arbitration    in accordance with the Arbitration and Conciliation Act, 1996 and amendments thereto. The dispute shall be settled by a panel of 1 (One) arbitrator, appointed by parties together. The seat and venue of arbitration shall be Pune, Maharashtra. The language of the arbitration shall be English. Any arbitration award by the arbitral tribunal shall be final and binding upon the parties, shall not be subject to appeal, and shall be enforced by judgment of a court of competent jurisdiction. The costs of arbitration shall be at the discretion of the arbitral tribunal.</p>
		</li>
		<li>
		<p>iii.	This Agreement and the relationship between the parties hereto shall be governed  by, and interpreted in accordance with, the laws of India and subject to the above Clause (Dispute Resolution) the courts of Pune, India shall have exclusive jurisdiction over all matters arising pursuant to this Agreement.</p>
		</li>
	</ul>
	<p><b>18. FORCE MAJEURE:</b></p>
	<ul>
		<li>
		<p>i. In the event either Party (the “Prevented Party”) is prevented from performing its obligations (except payment for the services utilized or agreed fixed cost, if any) under this Agreement by force majeure, such as earthquake, typhoon, flood, public commotion, torrential rains, heavy winds, storms or other acts of nature, fire, terrorist acts, threatened terrorists acts, explosion, acts of civil or military authority including the inability to obtain any required approvals or permits, strikes, riots, war, plagues, other epidemics, or other unforeseen events beyond the Prevented Party’s reasonable control (an Event of Force Majeure), the Prevented Party shall notify the other Party without delay and within fifteen (15) days thereafter shall provide detailed information concerning such event and documents evidencing such event, explaining the reasons for its inability to execute, or for its delay in the execution of, all or part of its obligations under this Agreement. Service Provider will not be responsible for any lost and damage occurred in Force majeure situation.</p>
		</li>
		<li>
		<p>ii. If an Event of Force Majeure occurs, neither Party shall be responsible for any damage, increased costs, or loss which the other Party may sustain by reason of such a failure or delay of performance, and such failure or delay shall not be deemed a breach of this Agreement. The Prevented Party shall take reasonable means to minimize or remove the effects of an Event of Force Majeure and, within the shortest reasonable time, attempt to resume performance of the obligations delayed or prevented by the Event of Force Majeure.</p>
		</li>
	</ul>
	<p><b>19. MISCELLANEOUS PROVISIONS</b></p>
	<ul>
		<li>
		<p>i. Assignment: This Agreement and the rights and obligations herein may not be assigned by the Customer to the other without the written consent of the other Party.</p>
		</li>
		<li>
		<p>ii. Amendments and Waivers: This Agreement may be amended time to time by the Service Provider and same shall be notified and updated on Service Provider’s Portal. Any amendment or waiver effected in accordance with this Clause 13.5 shall be binding upon both Parties.</p>
		</li>
		<li>
		<p>iii.	Notices: Except as may be otherwise provided herein, all notices, requests, waivers and other communications (“Notices”) shall be deemed to be delivered as provided herein: (a) if delivered to the addressee (“Receiving Party”) by hand: upon the Notice being acknowledged by written receipt by the Receiving Party; (b) if sent by facsimile: upon the receipt of transmission report confirming transmission; (c) if sent via an overnight courier: upon receipt (evidenced by proof of delivery); (d) if sent via electronic mail: upon such email being sent (outgoing mail logs can be provided as proof, as required). The Notices shall be addressed  to  the  Parties  at  the  contact details provided below. Each Party shall promptly inform the other Parties of any change to its contact details.</p>
		</li>
		<li>
			<p><b>To the Customer:</b></p>
			<ul>
				<li>
				<p><b> Address:</b> <?php echo $profile->cmp_address .' '.$profile->cmp_city .' '.$profile->cmp_state .' '.$profile->cmp_pincode;?></p>
				</li>
				<li>
				<p><b>E-mail:</b> <?php echo $profile->email;?></p>
				</li>
			</ul>
			<p><b>To the Service Provider:</b></p>
			<ul>
				<li>
				<p><b>Address:</b> Building# B1, Kumar Cerebrum IT Park, Kalyani Nagar, Pune, Maharashtra - 411014</p>
				</li>
				<li>
				<p><b>Contact:</b> +91 (20) 6729 4261</p>
				</li>
				<li>
				<p><b>E-mail:</b> wallet.support@xpressbees.com</p>
				</li>
			</ul>
		</li>
		<li>
		<p>iv. Entire Agreement: This Agreement, the Annexures, and recitals hereto (which are hereby expressly incorporated herein by reference) constitutes the entire understanding between the Parties and supersedes all other discussions and understanding between the Parties.</p>
		</li>	
		<li>
		<p>v. Survival: The provisions of Clauses Intellectual Property Rights, Confidentiality, Indemnification and such other provisions of this agreement, which are by their nature, intended to survive the termination of this Agreement, shall survive the termination of this Agreement.</p>
		</li>
		<li>
		<p>vi. No Partnership: Nothing contained in this Agreement shall be construed or interpreted as constituting a partnership or a joint venture between the Parties. Neither Party shall have any authority to bind the other Party in any manner whatsoever. This Agreement shall be construed to have been entered on a principal-to-principal basis.</p>
		</li>
	</ul>

	<p><b>The Customer agrees and acknowledges that it has read the aforesaid terms and condition and hereby agrees to adhere to the Same.</b></p>
	<p>For and on behalf of Merchant</p>
	<p>-----------------------------</p>

	<p>For and on behalf of Company</p>
	<p>-----------------------------</p>

	<ul>
		<h5 align="center">ANNEXURE A</h5>
		<li>
			<p>INDICATIVE LIST OF PROHIBITED ITEMS</p>
			<ul>
				<li>
				
				<p>Explosives</p>
				<p>Dangerous Liquids/Semi Liquids Radioactive Material Gases</p>
				<p>Magnetized Material Poisonous/Corrosive Material Stuffed Toys Flammables</p>
				<p>Acatyle benzoyl peroxide solid or solutions</p>
				<p>Aerolein un-inhibited aerosol products/ class of poison A.O.S. Air liquid non- pressurised/aluminium dethyl monocholoride Alluminium Dross</p>
				<p>Wet Arsine Black Powder Bombs Explosive Caps Blasting</p>
				<p>Cholorphin and Methyl Bromide Mixtures Cholorphin and Methyl Chloride Mixtures Cigarattes self-lighter</p>
				<p>Disoprophybenzene Hydroperoxide solution Ethyl Acrylete Unhibited Explosives or explosive devices Fire extinguisher charges</p>
				<p>Fuses</p>
				<p>Detonating Grenade Bursting Charge Grenades Tear Gas Hydrogen Liquid Hydrogen Sulfide</p>
				<p>Isopropyl Percarbonate stabilised Isopropyl Percarbonate unstabilised Low Explosives Mines Explosives Nickel Carbonyl Acetal</p>
				<p>Acetone Ammonium Flouride Argon Gaseous Material</p>
				<p>Formic Acid Fule or aviation turbine engine Barium Chlorate benzene Burneol</p>
				<p>Calcium Chlorate</p>
				<p>Carbon Dioxide Gaseous or liquified Charcoal activated Nitrogen Gaesous & Silver Nitrate  Copper  Vyanide Crude Oil Petroleum Discatyle Diethylamine Ether</p>
				<p>Ferric Chloride Arsenic Acid Solid. Helium Gas Hydrochloric and Mixtures Lead Nitrate matches</p>
				<p>Safety (Book card or strike box) Malaththion perfumes Methanol Chloroform</p>
				<p>Indian Postal Articles Currency Philately Pornography Bullion Drugs and Narcotics (Illegal)</p>
				<p>Firearms, parts thereof and ammunition Precious & Semi-Precious Items</p>
				</li>
			</ul>
		</li>	
	</ul>
	<p align="center"><b>ANNEXURE B</b></p>
	<table class="table table-bordered table-sm table-hover" style="width: 90%;padding: 5px;border-collapse: collapse;margin: auto !important;">
		<tbody>
			<tr>
				<th colspan="3" style="text-align: center;">Standard Operating Procedure </th>
			</tr>
			<tr>
				<td>Heading </td>
				<td>Description</td>
				<td>Service Provider Adherence </td>
			</tr>
			<tr>
				<th rowspan="12">First Mile SOP </th>
			</tr>
			<tr>
				<td>Standard Pickup/ Manifestation Cut off - 11:30 AM </td>
				<td></td>
			</tr>
			<tr>
				<td>Shipments Manifested till 11:30 AM, will be eligible for same day pickup.</td>
				<th>Maximum Pick-up attempt on day 0</th>
			</tr>
			<tr>
				<td>Pickup requests will be available for 3 days after manifestation. If the first mile pickup is not completed for mentioned reason, Service Provider will arrange three attempts as per SOP post which it will
					get truncated.</td>
				<td></td>
			</tr>
			<tr>
				<td>Pickup Escalations should be raised before 12:00 noon to arrange same day pickup. </td>
				<th>Maximum Pick-up attempt on day 0</th>
			</tr>
			<tr>
				<td>
					Service Provider will share First Mile Pickup - MIS report daily, it will include cases of two categories:
				</td>
				<th rowspan="3">
					If pick up not arranged, then share reasons against pick up not done in pick up performance report.
				</th>
			</tr>
			<tr>
				<td>1. Where pickup is completed.</td>
			</tr>
			<tr>
				<td>2. Where pickup is attempted but not completed.</td>
			</tr>
			<tr>
				<td>All vendor/DS pickups will be done with 100% Temp scan at the vendor's location, with temp scan logs being pushed over API.</td>
				<td></td>
			</tr>
			<tr>
				<td>Post Pickup if any shipment is not scanned within 24 hrs same needs to be highlighted to respected KAM / SPOC within 48hrs of Temp in scan / Pickup Done.</td>
				<td></td>
			</tr>
			<tr>
				<td>Service Provider will not arrange to pick "Pre ship Cancelled/RTO" Shipments. Temp scan is not allowed on RTO Notified shipments. Post pickup if soft data is not available, then Service Provider will RTO
					the shipments and will apply Local Pickup and RTO Charges.</td>
				<td></td>
			</tr>
			<tr>
				<td>For Out of Pickup area: Service Provider vendor Pin code is serviceable, but address is out of pickup area. </td>
				<td>Service Provider can arrange pickup for a minimum volume commitment of 150 shipments per day and the same needs to be pre-notified prior 2 days.</td>
			</tr>
			<tr>
				<th>Fragile shipment (Pickup SOP)</th>
				<td>Customer & seller should ensure that packaging is transport worthy and proper fragile stickers are affixed on the same. If the Service Provider representative is able to see visible issues in packaging,
					then representative will have the right not to pick the shipment. In case of proper packaging with Fragile Stickers, Service Provider will pick the shipments however we are unable to take any liability
					if shipment gets damaged.
				</td>
				<td></td>
			</tr>
			<tr>
				<th>First Mile Dispute</th>
				<td>Pickup disputes require to be raised within 24hrs – 48hrs. If submitted proof (including all shipment’s handover manifest copy) conclusively proves the handover, then security investigation shall be closed
					within 7 working days.
				</td>
			</tr>
			<tr>
				<th rowspan="15">Forward Life Cycle and SOP </th>
				<th>Forward Attempt TAT - (Pickup Day + TAT)</th>
				<td rowspan="6">Shipments will be attempted as per Promised Delivery date.</td>
			</tr>
			<tr>
				<td>LOCAL - 1 -3 days,</td>
			</tr>
			<tr>
				<td>REGIONAL - 3 -6 days,</td>
			</tr>
			<tr>
				<td>METRO - 3 -7 days,</td>
			</tr>
			<tr>
				<td>REST OF INDIA - 6 - 12 days,</td>
			</tr>
			<tr>
				<td>NE, J& K, KERALA - 8 - 15 days .</td>
			</tr>
			<tr>
				<td>Service Provider will ensure to attempt all shipment within 15 days of pick-up. </td>
				<td>Max within 15 days, Service Provider must ensure 100% attempt (Exempting in Force Majeure situation) </td>
			</tr>
			<tr>
				<th>After first attempt, if shipment is undelivered then - </th>
				<td></td>
			</tr>
			<tr>
				<td>a) Service Provider will arrange 2 attempts for Temporary NDR shipments as per SOP</td>
				<td></td>
			</tr>
			<tr>
				<td>b) 90% of reattempt requested shipments needs to close with attempt within 48 hrs post instruction received from Customer. (Eligibility - Shipments having less than 3 attempts) NDR Bifurcation - Pls. see
					below table.
				</td>
				<td></td>
			</tr>
			<tr>
				<td>NDR Report will be pushed through API as well as through NDR report. Customer must share alternates within 24 hours, failing to which Service Provider will process RTO. The NDR instructions must be shared
					on using the Portal / API and should be provided via email as well.</td>
				<td>NDR / attempted shipments will be processed for RTO according to SOP, on 15th day post pickup after completing the SOP attempt.</td>
			</tr>
			<tr>
				<td>Delivery Dispute Escalations needs to be highlighted within 48hrs post-delivery. (POD Dispute)</td>
				<td></td>
			</tr>
			<tr>
				<td>All Shipments handed over to Service Provider must carry valid tax invoice under the law. In case of any discrepancy in the invoice, customer need to pay the taxes and penalty, if levied by the tax department
					along with vehicle detention and legal charges. All such shipments will have extended lifecycle.</td>
				<td></td>
			</tr>
			<tr>
				<td>Customer shall ensure that no shipment which are prohibited and not travel worthy will be handed over to Service Provider. In case of any damage/loss to such shipment, Service Provider will not be liable
					for any loss/damage of such shipment.</td>
				<td></td>
			</tr>
			<tr>
				<td>Service Provider will not be liable for any debit against damage of Liquid / Frazile shipments.</td>
				<td></td>
			</tr>
			<tr>
				<th rowspan="8">RTO Life Cycle and SOP </th>
				<td>RTO shipment will be closed within 30 days post the “RTO Notification” pushed. </td>
				<td>Max 30 days post RTO Marked (Service Provider shall close shipments in return leg within 30 days from the latest RTO initiation date except during sale period & if the shipments fall under uncontrollable
					situations. )</td>
			</tr>
			<tr>
				<td>For RTO Undelivered cases- Service Provider will share the details, Customer must validate and share alternates within 48hrs.</td>
				<td>In case if RTO Undelivered shipments breaches the TAT, Service Provider will not accept any debit for TAT breach </td>
			</tr>
			<tr>
				<td>Post WHHandover – Any delivery dispute to be raised by client within 2 days of the RTO Delivery / Warehouse Handover date. Client shall keep the video footage of the same to provide the evidence of such
					dispute. </td>
				<td rowspan="6"></td>
			</tr>
			<tr>
				<td>Requirement to raise dispute:</td>
			</tr>
			<tr>
				<td>1. Video Footage for the handover and unboxing </td>
			</tr>
			<tr>
				<td>2. Packaging video evidencing the pick-up. </td>
			</tr>
			<tr>
				<td>Please note that no debit shall be accepted for Liquid/ Fragile/ prohibited items. </td>
			</tr>
			<tr>
				<td>Any Customer whose RTO is more than 40% in a particular month, Service Provider will not lodge any claim for any dispute related to product of such Customer. </td>
			</tr>
			<tr>
				<th rowspan="3">Reverse Pickup SOP</th>
				<td rowspan="3">The pickup attempt on the day 0 will organized as per cut off. For Non-QC – This is closed Box, no specific parameter will be checked. For QC – QC Parameter will be checked basis mutual consent.
				</td>
				<td></td>
			</tr>
			<tr>
				<td></td>
			</tr>
			<tr>
				<td height="40"></td>
			</tr>
			<tr>
				<th rowspan="4">Overall Life Cycle </th>
				<td>Service Provider shall provide closure for all shipments within 60 days of pick-up and shipment level NDC needs to be exchanged within 90 days. In case of festive season/ sale season the lifecycle gets extended
					automatically. Cases where Client instructions for RTO are made after 15 days of pick-up, the lifecycle of such shipment shall stand extended for such number of days . </td>
				<td></td>
			</tr>
			<tr>
				<td>E-way Bill is Mandatory -for all shipments above Rs. 50,000/- invoice value. Customer needs to share authorization to Service Provider for preparation of E-way bill</td>
				<td></td>
			</tr>
			<tr>
				<td>For Prepaid - OTP Based Delivery is aligned</td>
				<td></td>
			</tr>
			<tr>
				<td>OTP Verified - Consignee Refused Shipments will be RTO’ed same day.</td>
				<td></td>
			</tr>
		</tbody>
	</table>
	<br><br>
	<table class="table table-bordered table-sm table-hover" style="width: 90%;padding: 5px;border-collapse: collapse;margin: auto !important;">
		<thead>
			<tr>
				<th>NDR Status & SOP Attempt</th>
				<th></th>
				<th></th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>NDR Status</td>
				<td>Type</td>
			</tr>
			<tr>
				<td>Customer not available x Customer not available at given address and not reachable over phone</td>
				<td>Temporary NDR</td>
			</tr>
			<tr>
				<td>Customer not available x Office or Residence closed</td>
				<td>Temporary NDR</td>
			</tr>
			<tr>
				<td>Customer wants future delivery</td>
				<td>Temporary NDR</td>
			</tr>
			<tr>
				<td>Customer wants evening delivery</td>
				<td>Temporary NDR</td>
			</tr>
			<tr>
				<td>Doorstep delivery not attempted </td>
				<td>Temporary NDR</td>
			</tr>
			<tr>
				<td>COD amount not ready</td>
				<td>Temporary NDR</td>
			</tr>
			

			<tr>
				<td>Payment could not be completed</td>
				<td>Temporary NDR</td>
			</tr>
			<tr>
				<td>Residence/Office Closed: Can't Deliver</td>
				<td>Temporary NDR</td>
			</tr>
			<tr>
				<td>UnAssign Shipment from SR to ReAssign for delivery</td>
				<td>Temporary NDR</td>
			</tr>
			<tr>
				<td>Entry not permitted</td>
				<td>Temporary NDR</td>
			</tr>
			<tr>
				<td>Customer Not Available & Mobile not reachable</td>
				<td>Temporary NDR</td>
			</tr>
			<tr>
				<td>Delivery not attempted (time constraint)</td>
				<td>Temporary NDR</td>
			</tr>
			<tr>
				<td>Shipment Misroute</td>
				<td>Temporary NDR</td>
			</tr>
			<tr>
				<td>Future Delivery : Requested by Customer</td>
				<td>Temporary NDR</td>
			</tr>
			
			<tr>
				<td>Address incomplete</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Long Pin code</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Wrong Pin code</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Force majeure situation x Any natural calamity</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Force majeure situation x Political disturbances</td>
				<td>Permanent NDR</td>
			</tr>

			<tr>
				<td>Customer not available x Security Gate restriction and customer not contactable</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Customer not available x Entry not permitted in building or society</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Customer not available x Customer wants delivery at different address</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Customer not available x Customer out of station</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Customer refused to accept</td>
				<td>Permanent NDR</td>
			</tr>

			<tr>
				<td>Customer validation failure</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Customer wants open delivery</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Self-collect</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Shipment got stolen or lost after OFD</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Entry not permitted due to regulations</td>
				<td>Permanent NDR</td>
			</tr>

			<tr>
				<td>Add Incomplete/ Incorrect & Mobile not reachable</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>ODA (Out of Delivery Area)</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Delivered Dispute</td>
				<td>Permanent NDR</td>
			</tr>
			<tr> 
				<td>Non-Delivered Dispute</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Shipment seized by Govt Authority</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Natural Calamity Cannot Reach</td>
				<td>Permanent NDR</td>
			</tr>
			<tr>
				<td>Political Disturbance</td>
				<td>Subject to situation / Permanent NDR</td>
			</tr>
			<tr>
				<td>Work from Home</td>
				<td>Subject to situation / Permanent NDR</td>
			</tr>
			<tr>
				<td>Force majeure situation</td>
				<td>Subject to situation / Permanent NDR</td>
			</tr>
		</tbody>
	</table>
</div>