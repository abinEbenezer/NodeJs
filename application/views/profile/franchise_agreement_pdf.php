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
<div class="row" style="display: block;">
	<h5 align="center">Franchisee Agreement</h5>
	<p>The Franchisee Agreement (hereinafter referred to as “Agreement”) is made and executed at <?php echo date("j-M-Y");?> (“Effective Date”)</p>
	<h5 align="center">By and between</h5>
	<p><b>M/S BUSYBEES LOGISTICS SOLUTIONS PRIVATE LIMITED,</b> a company incorporated under the provisions of Companies Act 2013, bearing CIN - U74999PN2015PTC156176 and having its registered office at Unit 1A & 501A, Building B-1, Cerebrum IT Park, Kalyani Nagar, Vadgaonsheri, Pune 411014, Maharashtra, duly represented by its authorized signatory Mr. Sandesh Dabhade, (hereinafter referred to as <b>“XPRESSBEES”</b> or <b>“Franchisor”</b>, which term shall wherever the context is not repugnant to mean and include its successors-in-interest and permitted assigns) of the <b>FIRST PART</b>;</p>
	<p align="center"><b>And</b></p> 

<?php
if($profile->companytype == 'Sole Proprietorship')
{
?>
<p>Mr./Ms.&nbsp;<b><?php echo $profile->fname;?></b>&nbsp; S/o/D/o <b><?php echo $profile->relation;?></b>, aged about <b><?php echo $profile->age;?></b> years, bearing PAN &nbsp;<b><?php echo $profile->cmp_pan;?></b>, Residing at &nbsp;<b><?php echo $profile->cmp_res_address .' '.$profile->cmp_res_pincode .' '.$profile->cmp_res_city .' '.$profile->cmp_res_state ;?></b>, doing business in the name and style of M/S <b><?php echo $profile->company_name;?></b>, a proprietorship firm, having its principal place of business as <b><?php echo $profile->cmp_address .' '.$profile->cmp_city .' '.$profile->cmp_state .' '.$profile->cmp_pincode;?></b>,(hereinafter referred to as the <b>“Franchisee”,</b> which term shall always mean and include his successors, legal heirs, executors, permitted assignee and administrators, etc) of the SECOND PART.</p>
<?php
}
elseif($profile->companytype == 'Partnership')
{
?>
<p>M/S &nbsp;<b><?php echo $profile->company_name;?></b>&nbsp;, a Partnership firm registered under Partnership Act 1932 and having its principal office at <b><?php echo $profile->cmp_address .' '.$profile->cmp_city .' '.$profile->cmp_state .' '.$profile->cmp_pincode;?></b>, duly represented by its Partner Ms./Ms.<b><?php echo $profile->partner_name;?></b> S/o/D/o <b><?php echo $profile->partner_relation;?></b> aged about <b><?php echo $profile->partner_age;?></b> Residing at <b><?php echo $profile->partner_address;?></b> (hereinafter referred to as the <b>“Franchisee”,</b> which term shall always mean and include his successors, legal heirs, executors, permitted assignee and administrators, etc.) of the SECOND PART.</p>
<?php
}
elseif($profile->companytype == 'Limited Liability Partnership')
{
?>
<p>M/S &nbsp;<b><?php echo $profile->company_name;?></b>&nbsp;, a Limited Liability Partnership registered under Limited Liability Partnership Act 2008 bearing LLP-IN <b><?php echo $profile->llp_insignatory_name;?></b> and having its registered office at <b><?php echo $profile->cmp_address .' '.$profile->cmp_city .' '.$profile->cmp_state .' '.$profile->cmp_pincode;?></b>, duly represented by its Authorized Signatory <b><?php echo $profile->llp_signatory_name;?></b> (hereinafter referred to as the <b>“Franchisee”,</b> which term shall always mean and include his successors, legal heirs, executors, permitted assignee and administrators, etc.) of the SECOND PART.</p>
<?php
}
else
{
?>
<p>M/S &nbsp;<b><?php echo $profile->company_name;?></b>&nbsp;, a company registered under Companies Act 1956/2013 bearing CIN <b><?php echo $profile->cin;?></b> and having its registered office at <b><?php echo $profile->cmp_address .' '.$profile->cmp_city .' '.$profile->cmp_state .' '.$profile->cmp_pincode;?></b>, duly represented by its Authorized Signatory <b><?php echo $profile->signatory_name;?></b> (hereinafter referred to as the <b>“Franchisee”,</b> which term shall always mean and include his successors, legal heirs, executors, permitted assignee and administrators, etc.) of the SECOND PART.</p>
<?php
}
?>
<p>Hereinafter <b>“XPRESSBEES”</b> and <b>“FRANCHISEE”</b> individually be referred as “Party or party” and collectively be referred as “Parties”.</p>

<p align="center">WHEREAS</p>

<p>Xpressbees is engaged in the business of providing logistics solutions to various companies across pan India.</p>

<p align="center">WHEREAS</p>,

<p>Franchisee has represented to Xpressbees that it has the requisite expertise, skill, manpower, resources, infrastructure, licenses, permissions, and approvals in place to provide its services to Xpressbees under this Agreement.   </p>

<p align="center">WHEREAS</p>,

<p>based on the representations of the Franchisee, Xpressbees has decided to appoint Franchisee as its Franchisee and avail its Services.  </p>

<b>NOW THEREFORE in consideration of the mutual agreements and covenants hereafter set forth, the parties hereto agree as follows:</b>

<p><b>1. Appointment</b></p> 

<ul>
	<li>
		<p>a. XPRESSBEES hereby appoints Franchisee, on exclusive/non-exclusive basis, as may be agreed, to render the services which are more particularly described hereunder, for Customer(s) of XPRESSBEES and for its own Customer hereto and Franshisee hereby accepts such appointment.</p>
	</li>
</ul>

<p><b>2. Scope of Work</b></p>

<ul>
	<li>
	<p>a.Franchisee shall allocate and send personnel to the location(s) mutually agreed with Xpressbees for pick up and delivery of the consignment(s) on all days or Xpressbees shall also drop the consignment at Franchisee's location for availing delivery services for the client(s)/customer(s) for Xpressbees Detailed SOP is attached as Annexure A.</p>
	</li>
	<li>
	<p>b.In addition to the above, if applicable, Franshisee shall source client(s)/Customer(s) on their own as well and shall provide them Logistics services as per the standard operating procedure of Xpressbees attached as Annexure A, subject to Xpressbees’s written approval.</p>
	</li>
	<li>
	<p>c.Franchisee may perform its services under this Agreement from Xpressbees branch or may set-up their own office at its own cost as per the business requirement. The requisite infrastructures along with necessary hardware such as Computer, Scanner, Mobiles, and other stationery required for performing the assigned job shall be procured by the Franchisee at its own cost.</p>
	</li>
	<li>
	<p>d.Grant of Rights: Xpressbees hereby grants to the Franchisee, a royalty free, irrevocable, non-exclusive, non-transferable, non-sublicensable license to use its proprietary software for the purpose of performing the services in accordance with this Agreement. Franchisee shall use Xpressbees System and software for booking, forwarding, receiving, delivery, POD update and/or status update etc of the consignment.</p>
	</li> 
	<li>
	<p>e.That the Franchisee shall book all consignment(s) on the Xpressbees’s Consignment Notes and forward the same on Xpressbees manifest after properly bagging the parcels/ documents destination wise before handing over the consignment(s) to Xpressbees with the proper acknowledgement.</p>
	</li>
	<li>
	<p>f.Franchisee shall be responsible for ontime pick-up and booking of the consignment including but not limited to checking E-WayBill its validity and related updates, similarly for delivery and its updates. The Franchisee shall at all times be responsible for any mistake in booking and/or delivery in system, which may lead to incorrect generation of Part B E-way bill, and shall be liable to indemnify Xpressbees against any such any such penalty, cost, claim, and damages.</p>
	</li>
	<li>
	<p>g.The collection of fees from the client(s)/customer(s) sourced by the Franchisee shall at all times be the responsibility of the Franchisee. Further, Xpressbees shall make payments to the Franchisee within 15 days of post receipt of payment from the client/customer(s) sourced by the Franchisee.</p>
	</li>
	<li>
	<p>h.The Franchise shall ensure complete security, internal control, audit coverage, reporting and monitoring environment and business continuity management at all times.</p>
	</li>
</ul>

<p><b>3. Marketing & Advertisement:</b></p>

<ul>
	
	<li>
	<p>a.That the Franchisee shall market the Xpressbees's products/services as per the terms and conditions and Marketing & Sales Policy of the Company communicated to the Franchisee by Xpressbees from time to time. If required, the Franchisee shall be provided necessary help from the Xpressbees.</p>
	</li>
	<li>
	<p>b.It is agreed that if Xpressbees at any time objects to the Franchisee's advertisement and/or promotion, the Franchisee shall immediately withdraw and refrain from repeating such publicity. In particular, the Franchisee shall not make any inaccurate or unauthorized representation regarding the performance, tariff or availability of services.</p>
	</li>
	<li>
	<p>c.The Franchisee shall undertake any advertising activity only in the area where the business is operating after obtaining the due consent of Xpressbees especially for announcing any new services or any revision of the charges through such advertisements.</p>
	</li>
	<li>
	<p>d.Any cost consequential to the advertising that is not initiated by Xpressbees, shall be borne by the Franchisee and no claims for reimbursement of the costs shall be entertained.</p>
	</li>
</ul>

<p><b>4. Term</b></p>

<ul>
	<li>
	<p>a.The Agreement shall come into effect from __________and shall remain in full force and effect until terminated by the parties under this Agreement.</p>
	</li>
	<li>
	<p>b.The Agreement may be terminated by early determination by either party in pursuance to the terms and conditions as specified under termination clause of this Agreement.</p>
	</li>
	<li>
	<p>c.Any Annexure/s to the Agreement shall be valid from the effective date of the respective Annexure/s and shall remain in full force and effect until the termination expiry of that Annexure/s or this Agreement, whichever is earlier. XPRESSBEES reserves the right to suitably amend or modify the Annexure/s and their contents basis market conditions or business requirements.</p>
	</li>
</ul>

<p><b>5.Representation and Warranties</b></p>

<ul>
	<li>
	<p>a.Franchisee represents and warrants that it is authorized to enter into this Agreement and that this Agreement is a valid and binding obligation on the Franchisee, and that the execution and performance of this Agreement is lawful and (i) does not constitute a default, acceleration or violates any other agreement to which Franchisee may be a party (ii) does not violate applicable law or any judgment, injunction, order or decree of any Government authority having jurisdiction over it.</p>
	</li>
	<li>
	<p>b.Franchisee represents and warrants that it has competence and capability to render the services. The Franchisee further represents and warrants that it has all the necessary infrastructure in place that is required to provide services under this Agreement.</p>
	</li>
	<li>
	<p>c.Franchisee represents and warrants that the vehicles used for providing transportation service shall be roadworthy and in running and mechanically fit condition and that it shall hold valid Registration Certificate, permits, Fitness certificate, Pollution Certificate, Comprehensive Insurance Policy etc. in respect of the vehicle deployed along with duly verified driver with valid driving license.</p>
	</li>
	<li>
	<p>d.Franchisee represents and warrants that it shall, at its own cost obtain and maintain all licenses, permits, approvals and registrations to be issued by local/national authorities as statutorily required to be obtained by it including but not limited to license and registration under Shops and Establishment Act, Trade License Contract Labour (Regulation & Abolition) Act, Motor Vehicles Act, Food Safety and Standard Act and any other applicable laws, rules, regulations and amendments made thereon to render the services as contemplated under this Agreement.</p>
	</li>
	<li>
	<p>e.Franchisee represents and warrants that it shall, submit with Xprressbees a copy of Shops and Establishment License/ copy of application, CLRA License/ copy of application and/or any other license within 14 (Fourteen) days of execution of this Agreement and shall at times maintain the valid license and apply for renewal of such license with the authority as may be applicable.</p>
	</li>
	<li>
	<p>f.Franchisee represents and warrants that it shall not for any reason whatsoever, other than due to an accident, stop the vehicle en-route and make any kind of demand from XPRESSBEES or its Customer. In case of any unforeseen event, where the vehicle with consignment is confiscated/seized by any authority, the Franchisee shall forthwith inform XPRESSBEES and on its approval immediately arrange to move the consignments to ensure timely delivery to the consignee.</p>
	</li>
	<li>
	<p>g.The Franchisee represents and warrants that it shall only act as the custodian of the consignment and shall not claim any ownership on the consignments by the way of lien or otherwise in its/his custody in any manner for any reason whatsoever.</p>
	</li>
	<li>
	<p>h.Throughout the term of this Agreement, the Franchisee has, and shall maintain, sufficient vehicles, resources, and a work force suitably qualified and trained to meet its obligations to render the services provided under the Agreement.</p>
	</li>
</ul>
	<p><b>6. Commercials</b></p> 
<ul>
	<li>
	<p>a.The Commercials and Service Levels and Penalties, Liquidity Damages for non-performance of obligations by the Franchisee under this Agreement are detailed in Annexure B & C.</p>
	</li>
</ul>
	<p><b>7. Service charges and conditions</b></p>
<ul>
	<li>
	<p>a.In consideration of Franchisee rendering the services to XPRESSBEES pursuant to this Agreement, XPRESSBEES shall pay to the Franchisee service charges as more particularly described in Annexure – II (“Service Charges”).</p>
	</li>
	<li>
	<p>b.Franchisee shall be paid Service Charges for the business sourced to Xpressbees and consignment transported as per the Commercial Terms mentioned in Annexure II hereto, if applicable.</p>
	</li>
	<li>
	<p>c.Any levies, duties and taxes prescribed by the Government shall be payable extra.</p>
	</li>
	<li>
	<p>d.XPRESSBEES reserves the right to decrease/increase Service Charges for consignments transportation service in line with fuel price decrease/increase from time to time.</p>
	</li>
	<li>
	<p>e.XPRESSBEES also reserves its right to deduct the charges on account of any damage/ pilferage of consignment and/or service failure such as late delivery, missed pick up, missed documents, incorrect update etc. by Franchisee, while providing services, if any client/customer deducts such charges from XPRESSBEES ‘s account.</p>
	</li>
	<li>
	<p>f.The payment so made by XPRESSBEES shall be after adjusting any deductions as authorized under this Agreement or any adjustments made by the customer and after the deduction of tax at source, all the Government levies, taxes, surcharges, etc. as applicable from time to time.</p>
	</li>
	<li>
	<p>g.Payments made after making the aforesaid deductions shall be treated as payments made in full discharge of the respective bills.</p>
	</li>
	<li>
	<p>h.All the bills pertaining to services shall be submitted to XPRESSBEES along with supporting documents within thirty (30) days of completion of Billing Cycle (as defined in Annexure II), and no bills shall be accepted thereafter.</p>
	</li>
	<li>
	<p>i.Financial NDC: Franchisee and Xpressbees shall sign a No Dues Certificate every month unless otherwise agreed in writing.</p>
	</li>
	<li>
	<p>j.In case Franchisee fails to provide services as per the instructions and Standard operating procedure of XPRESSBEES, XPRESSBEES shall be entitled to immediately engage services from other the Franchisee/Service Provider without any further notice to Franchisee and recover any extra amount paid to such Franchisee/service provider. Franchisee has to inform about his unavailability to XPRESSBEES 24 hours before actual time of pick up or delivery or service.</p>
	</li>
	<li>
	<p>k.XPRESSBEES shall not be liable to pay any other cost /compensation/penalties/charges other than those mentioned in terms of this Agreement.</p>
	</li>
	<li>
	<p>l.The payment of GST is applicable from 1st July 2017 or from such subsequent date as the Franchisee has acquired the Franchise, shall be the responsibility of the Franchisee to make the GST payment. The Franchisee has to register and remit the liability to the appropriate Government Authority directly. A copy of the GST registration obtained by the Franchisee shall be submitted to Xpressbees for its record.</p>
	</li>
</ul>

	<p><b>8. Obligations of Franchise</b></p> 
<ul>
	<li>
	<p>a.XPRESSBEES shall not be responsible for any fees, salary, commission, bonus or other statutory payments due to personnel deployed by Franchisee. Franchisee shall be exclusively responsible for discharging all obligations to its personnel as may be required under the law and Franchisee shall indemnify XPRESSBEES against all liabilities that may accrue to XPRESSBEES for non-compliance of provisions of any such laws.</p>
	</li>
	<li>
	<p>b.Franchisee to maintain adequate number of drivers/personnel to ensure rotation in transit and replacement on completion of trips, so as to ensure adequate rest for the drivers.</p>
	</li>
	<li>
	<p>c.Franchisee shall provide all the information on movement of vehicles/trucks from one place to another in the format as prescribed by XPRESSBEES from time to time.</p>
	</li>
	<li>
	<p>d.Franchisee shall ensure compliance with applicable laws and regulations relating to handling, storage, transportation, recycling and disposing of hazardous and non-hazardous waste (including but not limited to petroleum-based waste and effluence), and if required obtain the necessary permits and demonstrate compliance with those permits. Franchisee shall establish a procedure for the handling, storing, transportation and disposal of hazardous waste that prevents harmful emissions to air, ground, and water, prevent risks of ignition/explosion and ensure workers health and safety.</p>
	</li>
	<li>
	<p>e.The Franchisee may be required to provide a security deposit as more particularly described in on boarding form. XPRESSBEES shall be entitled to adjust the amount from Security deposit without any notice to Franchisee in case of any instances of non- adherence by the Franchisee of the stipulations of Clause 7, 10 or 11 or any of the clause of this Agreement. XPRESSBEES after a periodic review may increase the amount of security deposit as mutually agreed between the parties. It is agreed that if, in any month, the business growth of the Franchisee is such and is consistently so, for a period of six months, necessitating an increase in the quantum of Security Deposit fixed for the Franchisee, on proper scrutiny and analysis, Xpressbees reserves the right to increase security deposit proportionate to the increase in business and communicate the same to the Franchisee for payment forthwith and the Franchisee shall pay such additional deposit as may be fixed by Xpressbees.</p>
	</li>
	<li>
	<p>f.In the event of expiry or early termination of this Agreement, XPRESSBEES shall refund the Security Deposit amount to Franchisee within 90 days after the full and final settlement of all dues between the Franchisee and XPRESSBEES</p>
	</li>
	<li>
	<p>g.In order to ensure timely and proper transportation of the goods, the Franchisee shall ensure following compliance with respect to infrastructure and vehicle used by Franchisee for providing service under the Agreement.</p>
	</li>
	<li>
	<p>h.The vehicles used for providing transportation service provided by Franchisee shall be in good working condition, must meet all emission norms, with Fitness Certificate issued by RTO and should adhere to other statutory guidelines like age of the fleet permissible by competent authorities. The vehicles must be a containerized vehicle, in clean and hygienic condition with no holes or cracks with all the safety mechanisms/norms in place.</p>
	</li>
	<li>
	<p>i.XPRESSBEES reserves the right to inspect the vehicles at any time for roadworthiness and cleanliness. However, inspection of the vehicles by XPRESSBEES does not absolve the Franchisee of maintaining stipulated Service levels.</p>
	</li>
	<li>
	<p>j.Franchisee shall obtain and maintain valid vehicle permits for transportation of Consignments for the geographies in which they are required to operate. Franchisee representative shall take a photocopy of the vehicle registration papers, permits, fitness certificate, photo of driver along with vehicles after loading in required angles to verify the registration number and condition of vehicle, chassis/Engine number impression on white paper, driver’s license and keep/maintain the same on their files, for each trip undertaken, and especially where market vehicles are being used. XPRESSBEES reserves the right to audit all the records as and when required.</p>
	</li>
	<li>
	<p>k.Notwithstanding the above obligations, Franchisee shall keep exclusive possession and effective control over the vehicles/trucks which are used for transporting goods and no right, title and interest into or upon the said vehicle/truck has been or shall be transferred to XPRESSBEES in any event of whatsoever nature.</p>
	</li>
</ul>
	<p><b>9. Guidelines for transportation.</b></p> 
<ul>
	<li>
	<p>a.XPRESSBEES is logistics service provider and issues consignment note for every consignment.</p>
	</li>
	<li>
	<p>b.For effective tracking and control of the movement of the goods, Franchisee to install GPS tracking systems on all the vehicles that are used for transportation of Consignment.</p>
	</li>
	<li>
	<p>c.Franchisee must not overload the vehicle. In case of overload, Franchisee shall be responsible for any and all the consequences such as fine, penalty etc. levied by the Authorities.</p>
	</li>
	<li>
	<p>d.During monsoons, Franchisee shall take extra care for protecting the materials from exposure to moisture/air and rainwater and other elements.</p>
	</li>
	<li>
	<p>e.Franchisee shall ensure that before leaving the XPRESSBEES /Consignor’s premises, all requisite transportation related documents/permits are collected from XPRESSBEES /Consignor and duly checked to prevent any detention en route. Further, if Pick-up place is more than 50 Kms from the Franchisee office then Part B of the E-way bill must be updated before Franchisee leaves the Consignor place.</p>
	</li>
	<li>
	<p>f.Franchisee shall ensure that at no point in time during transit, the vehicle with Materials of XPRESSBEES and/or its Customers, be co-loaded with any material belonging to any other party/parties. In the event Franchisee carries material belonging to any other party/parties without XPRESSBEES written consent, XPRESSBEES reserves the right to not make the payment for the Services rendered under this Agreement and if the payment for such Service has been made, XPRESSBEES shall be free to deduct and/or recover such amount from any pending dues or future dues and/or in such manner as may be considered appropriate and also XPRESSBEES reserves the right to terminate this Agreement in such an event.</p>
	</li>
	<li>
	<p>g.At no point of time the consignment entrusted to Franchisee under this Agreement shall be transshipped. In the event of any transshipment/adjustment or extraneous loading transshipment shall be allowed only in case of:</p>
	<ul>
		<li>
		<p>i.permission given in writing by the authorized officer of XPRESSBEES ;</p>
		</li>
		<li>
		<p>ii.major vehicle breakdown/accident/seizure and if the same has been informed to XPRESSBEES immediately and agreed by XPRESSBEES in writing; and </p>
		</li>
		<li>
		<p>iii.Transshipment for multimodal transportation, with prior permission of XPRESSBEES, in writing.</p>
		</li>
	</ul>
	</li>
	<li>
	<p>h.Franchisee shall also maintain a list of vehicles and drivers used for transportation and furnish the same on demand by XPRESSBEES.</p>
	</li>
</ul>

<p><b>10. Information and Documents management</b></p> 
<ul>
	<li>
		<p>a.Franchisee shall collect the relevant documents, which may include but is not limited to the following, from the XPRESSBEES/Consignor at the time of collecting the consignment:</p>
		<ul>
			<li>
			<p>i.Original copy of Consignment Note/GCN,</p>
			</li>
			<li>
			<p>ii.Original/Extra copy of Delivery Challan (DC)/Invoice,</p>
			</li>
			<li>
			<p>iii.Duplicate copy of DC/Invoice for transporter (Cenvat copy) in original,</p>
			</li>
			<li>
			<p>iv.Any special permits, sales tax form, way bill or E way bill, and other documents which may be required for any state/transit through the state for un-interrupted transportation,</p>
			</li>
			<li>
			<p>v.GST numbers of the consignor/consignee wherever required, and/or</p>
			</li>
			<li>
			<p>vi.All relevant and statutory forms as per state requirements are to be collected by the Franchisee to ensure timely delivery and smooth transit.</p>
			</li>
		</ul>
	</li>
	<li>
	<p>b.On deliveries, Franchisee shall obtain proper acknowledgment from the consignee. Franchisee shall ensure that the acknowledgment and details such as name of the receiver, signature, seal and date of receipt is obtained. Franchisee shall produce the documentary evidence with respective bills indicating in-time and out-time of the vehicle. Maintain Vehicle trip sheet on daily basis.</p>
	</li>
	<li>
	<p>c.Franshisee shall maintain proper records and updates for booking, in-scan, out scan, transit, delivery of consignment in the system provided by Xpressbees.</p>
	</li>
</ul>

<p><b>11. Damage, shortage, and accident</b></p>
<ul>
	<li>
	<p>a.Franchisee shall set up one or several vehicle tracking points en-route, as required. Franchisee is expected to record and maintain all information about the vehicles carrying the consignments in-transit and shall provide XPRESSBEES with appropriate reports as requested and shall update the same in the system.</p>
	</li>
	<li>
	<p>b.Any damages caused to consignment when it is in the custody of Franchise during transit due to improper loading, unloading, stacking of the consignment in the vehicle or due to accident or negligence of the drivers/Franchisee shall be attributed to Franchisee and the cost of the same shall be recovered from Franchisee by Xpressbees. Also, any material found to be delivered in damaged, deteriorated or rusty condition shall be rejected and Franchisee shall incur the cost involved in reworking the said component to make it production/market worthy. In case, even after rework if the Material is not accepted then depending upon the loss, an appropriate amount towards the loss shall be recovered from Franchisee. Franchisee shall conduct the entire reworking in front of CCTV and Security and recording of the same shall be shared with Xpressbees.</p>
	</li>
	<li>
	<p>c.Franchisee shall be responsible for verifying the correctness in terms of quantity and quality of the consignment collected from the consignor as well as to collect the required documents from the consignor. For short-delivery of the materials against actual materials booked from sources, the cost of the component shall be directly recovered from Franchisee. However, in the cases of packed Materials, Franchisee shall be held responsible only if the packing is torn or damaged and verified by consignee after delivery.</p>
	</li>
	<li>
	<p>d.Penalties for non-adherence to Service Levels are detailed in Annexure II (Commercial Terms). The Franchisee agrees that any penalties, fines, liabilities, adjustments, etc. (including those specifically mentioned herein) imposed by XPRESSBEES Customer on XPRESSBEES at any time during or after the term of this Agreement, shall be transferred to and shall be borne by the Franchisee. Any such penalties, fines, liabilities, adjustments, etc. shall be deemed to be part of this Agreement.</p>
	</li>
	<li>
	<p>e.XPRESSBEES shall impose the said penalties, fines, liabilities, adjustments, etc. on the Franchisee in the manner as deemed fit by XPRESSBEES.</p>
	</li>
</ul>

<p><b>12. Bank Account & Inspection of Books of Accounts:</b></p>
<ul>
	<li>
	<p>a.The Franchisee shall open a Bank Account in his/her name/Franchise name in his/her territory so as to permit/promote cheque transactions of his/her firm.</p>
	</li>
	<li>
	<p>b.That the Franchisee will not be allowed to open any Bank Account in the name of "Xpressbeess" or any similar name.</p>
	</li>
	<li>
	<p>c.That the Franchisee shall have no authority to raise loans or borrow in the name of Xpressbees and it is expressly understood that Xpressbees shall in no way be responsible for any debts or other liability/obligation created by the Franchisee for the purpose of business.</p>
	</li>
	<li>
	<p>d.That the Franchisee shall keep/maintain as may be approved by Xpressbees all such books of accounts, files, documents and papers and shall enter or cause to be entered therein the usual shipments or particulars of shipments etc., booked and dispatched, received and delivered, the expenses incurred and the money received on behalf of Xpressbees and shall at all times provide faithful information periodically, accurate accounts of all business dealings and also the statements, books of accounts etc., to Xpressbees.</p>
	</li>
	<li>
	<p>e.The said books of accounts shall be kept at the office of the Franchisee and shall remain available at all times for inspection by the authorized personnel of Xpressbees.</p>
	</li>
	<li>
	<p>f.That the Franchisee shall maintain true and proper statement of accounts relating to the business and the same shall be audited by a Practicing Chartered Accountant appointed by him/her. If need be, Xpressbees shall also have the option to appoint a Chartered Accountant for the purpose.</p>
	</li>
	<li>
	<p>g.That the Franchisee shall submit his/her audited annual accounts every year to Xpressbees.</p>
	</li>
	<li>
	<p>h.That in order to assure Xpressbees that the Franchisee is carrying out all his obligations under this Agreement, the Franchisee shall allow Xpressbees 's representative/s from time to time as desired to examine the Franchisee accounts and records, place/s of business, service facilities and other necessary infrastructure relating to the services rendered.</p>
	</li>
	<li>
	<p>i.That in the event of breach or infringement of any of the covenants contained in the above by the Franchisee, the Company will be entitled to claim  from  the Franchisee adequate compensation for damage, if any, and shall have the right to forthwith terminate this Agreement.</p>
	</li>
</ul>
	
	<p><b>13. Risk, Insurance, and Indemnity</b></p>
<ul>
	<li>
	<p>a.In case of any accident of the vehicles, Franchisee shall inform XPRESSBEES of the same immediately and take appropriate steps to file an FIR at its own cost, depute his/her/its’ representative to reach the accident place immediately and take all necessary precautions to keep the consignment in safe custody and take adequate written permission from XPRESSBEES for transshipment and further movement. Franchisee shall ensure to facilitate and provide proper documentations to XPRESSBEES, the Customer or surveyor of underwriter for necessary survey of the Material and provide a copy of the FIR, Panchnama of the accident, and Accident report along with driver license copy, so filed to XPRESSBEES within a maximum of 24 hours from the time of accident. All accidents are to be intimated by Franchisee to XPRESSBEES immediately on such occurrence. However, adherence to above said acts does not absolve the Franchisee to pay entire loss amount to XPRESSBEES or its Customers.</p>
	</li>
	<li>
	<p>b.In case of any vehicle missing, damage, dacoity or theft en-route or in case of the vehicle or Materials destroyed by fire, Franchisee shall ensure that the incidence gets reported to the concerned police station with full details of such incident along with driver’s name, license number etc. and get an FIR registered. Franchisee shall also immediately report the matter to XPRESSBEES representative, along with a copy of police report/Panchnama and FIR within 24 hours of incident to enable them to take up the matter with the Insurance Company and follow-up till recovery of vehicle/materials or police investigation/final report. Failure on the part of Franchisee to provide the same shall entitle XPRESSBEES and/or its Customers to claim compensation from Franchisee for the losses suffered by XPRESSBEES and/or its Customers in respect of the Materials lost or damaged. However, nothing mentioned herein shall absolve the Franchisee from its liability and the Franchisee shall be liable to pay, on demand, the cost of the materials missing, damaged or stolen.</p>
	</li>
	<li>
	<p>c.Franchisee undertakes to ensure that comprehensive insurance policies of the vehicles used for providing transportation service are obtained and are valid at all times.</p>
	</li>
	<li>
	<p>d.Franchisee hereby indemnifies XPRESSBEES and keeps it indemnified against all claims, damages, costs, liabilities, and expenses including reasonable attorneys' fees and expenses (collectively "Losses") etc. that may be alleged, imposed, suffered or incurred by XPRESSBEES, resulting from third Party claims, demands and causes of action (collectively, the "Claims"), arising out of, incident to, or resulting directly or indirectly from:</p>
		<ul>
		<li>
		<p>i.damage or loss of Material due to the occurrence of incidents/accidents as provided herein above;</p></li>
		<li>
		<p>ii.	Franchisee defaulting in comprehensively insuring the vehicles; </p>
		</li>
		<li>
		<p>iii.	the covenants, representations and warranties made by Franchisee, being untrue and false;</p>
		</li>
		<li>
		<p>iv.negligence or misconduct of the Franchisee in the performance of its obligations under this Agreement;</p>
		</li>
		<li>
		<p>v.a breach by the Franchisee of any provisions, representation and warranties, and obligations of this Agreement;</p>
		</li>
		<li>
		<p>vi.any third party claims in relation to the Services or the acts of the Franchisee or his representatives, personnel, etc.;</p>
		</li>
		<li>
		<p>vii.	Claims or acts of sub-contractors, personnel, employees, agents, etc. of the Franchisee;</p>
		</li>
		<li>
		<p>viii.fraud, negligence, or willful misconduct;</p>
		</li>
		<li>
		<p>ix.infringement of any intellectual property rights or proprietary rights of Xpressbees and/or any third party; and/or</p></li>
		<li>
		<p>x.breach of confidentiality obligation and violation of applicable laws.</p>
		</li>
		</ul>
	</li>
</ul>

	<p><b>14. Limitation of Liability</b></p>
<ul>
	<li>
	<p>a.The Franchisee shall settle all the claims, demands, expenses of its sub-contractor/representative/third party, who have been appointed for rendering the Services under this Agreement immediately on or after they are due. XPRESSBEES shall not be liable or responsible for payment to any sub-contractor/representative/third party. Franchisee shall also indemnify XPRESSBEES and keep indemnifying XPRESSBEES against all claims, demands, losses, court orders etc. arisen due to non-payment by Franchisee to its sub-contractor/representative/third party or otherwise.</p>
	</li>
	<li>
	<p>b.XPRESSBEES shall not be liable to Franchisee or any other third party for any direct, indirect, incidental, or consequential loss, loss of profit, damage, expense, or cost arising out of performance or non-performance of its obligation under this Agreement.</p>
	</li>
	<li>
	<p>c.Under no circumstances will XPRESSBEES, or any director, officer, employee, agent, or contractor be liable to the Franchisee for indirect, incidental, consequential, special, or exemplary losses or damages arising from the agreement, under tort, common law or under public policy, even if the Franchisee has been advised of the possibility of such damages, such as, but not limited to, loss of revenue, loss of goodwill or anticipated profits or business loss.</p>
	</li>
</ul>

<p><b>15. Termination</b></p>
<ul>
	<li>
	<p>a.	Either Party may terminate this Agreement in case the other Party has committed a breach of any of the terms of this Agreement and has not cured such breach within a period of thirty (30) days from the date of receipt of the written notice from the aggrieved Party requesting it to so cure such breach.</p>
	</li>
	<li>
		<p>b.This Agreement can be terminated by either Party as follows:</p>
		<ul>
			<li>
			<p>i.With 30 days prior written notice by XPRESSBEES without assigning reason.</p>
			</li>
			<li>
			<p>ii.With 60 days prior written notice by Franchisee without assigning reason.</p>
			</li>
		</ul>
	</li>
	<li>
		<p>c.Either Party may immediately terminate this Agreement by giving written notice to the other Party in the following circumstances:</p>
		<ul>
			<li>
			<p>i.The other Party goes into liquidation, or a winding up order is passed against it, or it suffers the appointment of a receiver, trustee or similar officer of the whole or part of its business or assets, or it files a petition seeking reorganization, composition or similar relief, or it takes any action under any law regarding insolvency;</p>
			</li>
			<li>
			<p>ii.The representation and warranties made by the other Party are false or misleading.</p>
			</li>
		</ul>
	</li>
</ul>
	<p><b>16. Effect of termination</b></p>
<ul>
	<li>
	<p>a.Upon termination of this Agreement, Franchisee shall hand over to XPRESSBEES, all property including but not limited to Xpressbees software and system, consignments, including all documents in soft or hard form, belonging to XPRESSBEES, within seven (7) days of expiration/termination. Only thereafter shall the Franchisee be entitled to any amounts due to it from XPRESSBEES under this Agreement.</p>
	</li>
	<li>
	<p>b.Any outstanding dues of the Franchisee payable for the Services performed till the date of termination, shall be paid by XPRESSBEES after due reconciliation.</p>
	</li>
</ul>
	
	<p><b>17. Relationship between the parties</b></p>
<ul>
	<li>
	<p>a.Nothing in this Agreement is to be construed to make Franchisee and XPRESSBEES a partner, an agent or legal representative of the other for any purpose. Neither Party has any right or authority to accept any service of process or to receive any notices on behalf of the other Party or to enter into any commitments, undertakings, or agreements purporting to obligate such other Party in any way, or to amend, modify or vary any existing agreements to which such other Party may be a party. Each Party shall be solely responsible for compliance with applicable/existing laws, decrees, regulations or orders affecting the agents, representatives, employees or workers of such Party, and shall hold the other Party harmless from any claims whatsoever arising in connection therewith. If such claim comes to the knowledge of XPRESSBEES, XPRESSBEES shall be entitled to terminate this Agreement.</p>
	</li>
</ul>

	<p><b>18. Assignment and sub-contracting</b></p>
<ul>
	<li>
	<p>a.Franchisee shall not sub-contract and/or assign and/or transfer this Agreement and or any rights and/or obligation under this Agreement wholly or in part to any other person or entity, without the prior written consent of XPRESSBEES.</p>
	</li>
</ul>
	
	<p><b>19. Intellectual Property Right</b></p>
<ul>
	<li>
	<p>a.Xpressbees shall own and retain all Intellectual Property Rights in and to the Xpressbees Materials and the Franchisee acknowledges that ownership of (including, without limitation, ownership of all Intellectual Property Rights in) any xpressbees Material shall remain vested in xpressbees and/or its  licensors (as the case may be).</p>
	</li>
	<li>
	<p>b.Xpressbees hereby grants to the Franchisee a non-exclusive, non-transferable, royalty-free license to use the Xpressbees Material(in object code form) for the purpose of and to the extent necessary for receiving the Services and to enable the Franchisee to use and enjoy the benefit of any such Xpressbees Materials for the sole purposes defined in this Agreement ("License"). Upon to the grant of the License, the Franchisee shall not copy, reproduce, modify, make derivative works of, reverse engineer, decompile, disassemble or attempt to derive the source code of any Xpressbees Materials.</p>
	</li>
	<li>
	<p>c.Franchisee agrees and acknowledges that the display portion of the sign board, etc. containing Xpressbees's name and trademark shall at all times be Xpressbees's exclusive property subject to the permitted usage at Franchisee's business premises as specified herein in sub-clause (b) of this clause. The Franchisee shall in co-ordination with Xpressbees's local representative have the same installed for display at a prominent location outside Franchisee's business premises in the manner required by Xpressbees to ensure optimum visibility. The visibility of the signboard shall not be hampered by any structure, other boards or any other items. On termination or expiry of this Agreement, the Franchisee shall forthwith destroy or return the sign board, banners, other display materials, articles and documents containing Xpressbees's name and trademark.</p>
	</li>
	<li>
	<p>d.For the purpose of this Agreement, <b>“Xpressbees Materials”</b> means materials provided by Xpressbees to the Franchisee in connection with this Agreement (including but not limited to Xpressbees name, logo and trademarks, system, software and any third party materials provided by Xpreesbees to the Franchisee in connection with this Agreement).</p>
	</li>
	<li>
	<p>e.For the purpose of this Agreement <b>“Intellectual Property”</b> shall mean all the intellectual property rights existing as on the execution date or any time thereafter and shall include trademarks, copyrights, patents, patent applications and other patent rights (including any divisions, continuations, continuations-in-part, substitutions or reissues thereof, amendments, additions, service marks, logos, brand names, get-up, trade names, internet domain names, or corporate names, rights in designs, copyright (including rights in computer software and any related source codes, object codes, and documentation related thereto), software products and any other intellectual property rights, whether registered or unregistered and including applications for registration, and all rights or forms of protection having equivalent or similar effect anywhere in the world.</p>
	</li>
</ul>
	
	<p><b>20. Confidentiality</b></p>
<ul>
	<li>
	<p>a.Confidentiality Obligation: Both Parties shall keep confidential (and to ensure that its officers, employees, agents, affiliates, and professional and other advisers keep confidential) any Confidential Information. Both Parties shall not, and shall procure that none of their directors, officers, employees, agents, affiliates, or professional advisers shall use Confidential Information for any purpose other than for the provision of  services and for performance under this Agreement.</p>
	</li>
	<li>
		<p>b.Exceptions from Confidentiality Obligations: The obligation of confidentiality under this article does not apply to:</p>
		<ul>
			<li>
			<p>i.information which is independently developed by a Party or acquired from a third party to the extent that it is acquired otherwise than as a result of a breach of this Clause and with the right to disclose the same;</p>
			</li>
			<li>
			<p>ii.the disclosure of information to the extent required to be disclosed by any applicable law, any governmental authority to whose rules, orders or decrees a Party is subject, any stock exchange rule or regulation or any binding judgment, order, rule or requirement of any court, arbitral tribunal, or other competent authority;</p>
			</li>
			<li>
			<p>iii.the disclosure in confidence to a Party’s officers, employees or agents of information required to be disclosed for a purpose incidental to the Agreement;</p>
			</li>
			<li>
			<p>iv.Information which comes within the public domain (otherwise than as a result of a breach of this Clause 18).</p>
			</li>
		</ul>
	</li>
	<li>
		<p>c.Employees, agents, and advisers: Both Parties shall inform any officer, employee, or agent or any professional or other adviser advising it in relation to the matters referred to in the Agreement, or to whom it provides Confidential Information, that such information is confidential and shall instruct them:</p>
		<ul>
			<li>
			<p>i.to keep it confidential; and</p>
			</li>
			<li>
				<p>ii.	Not to disclose it to any third party (other than those persons to whom it has already been disclosed in accordance with the terms of the Agreement).</p>
			</li>
			<li>
				<p>iii.	The Party is responsible for any breach of this Clause 11 by the person to whom it has disclosed the Confidential Information to.</p>
			</li>
		</ul>
	</li>	
	<li>
	<p>d.Return of Confidential Information: If the Agreement terminates, the disclosing Party may by notice require the recipient Party to promptly return all Confidential information.</p>
		<ul>
			<li>
			<p>i.return all documents containing Confidential Information which have been provided by or on behalf of the Party demanding the return of Confidential Information; and</p>
			</li>
			<li>
			<p>ii.Destroy any copies of such documents and any document containing or made from or with reference to the Confidential Information and take all reasonable steps to expunge all Confidential Information from any computer, word processor or other device containing Confidential Information.</p>
			</li>
		</ul>
	</li>
</ul>

	<p><b>21. Customer Service</b></p>
<ul>
	<li>
		<p>a.Responsibility while Booking the Shipments:</p>
		<ul>
			<li>
			<p>i.it is the duty of the Franchisee to respond cautiously and courteously to the queries of the customers immediately without loss of time and provide them with requisite information and solution. While doing so, the Franchisee shall ensure that the same falls within the framework of the existing Xpressbees policies and procedures. The Franchisee on receipt of any complaint shall get in touch with the respective Sub-Branch/Branch/AO/RO of Xpressbees and co-ordinate with the complainant without misleading the customers or making any false commitments, failing which the Franchisee shall be liable for the consequences thereof.</p>
			</li>
			<li>
			<p>ii.Franchisee shall be held responsible if he fails to abide by Xpressbees policy while accepting shipments for booking from the customers, forwarding these immediately in suitably packed and intact conditions at the origin/receiving Stations and for handling and delivering the shipments in time and in perfect condition at the destination.</p>
			</li>
			<li>
			<p>iii.That it is the duty of the Franchisee/ BA to adhere to Xpressbees policy in handling the shipments especially in case of Non-dox shipments/cargo and high value "Mentioned" shipments both while accepting booking from the customers.</p>
			</li>
		</ul>
	</li>
	<li>
		<p><b>b.Customer Claim & Compensation:</b></p>
		<ul>
			<li>
			<p>i.That if the customers claim compensation due to service failure, reason of which is directly attributed to the Franchisee, then such Franchisee shall be liable for settlement of claims, if any, and he/she has to negotiate and settle the claim with the customers. Any help in this regard would be made available by the Sub-Branch/Branch/AO/RO of Xpressbees.</p>
			</li>
			<li>
			<p>ii.That in such cases, even though the claim amount is limited to Rs. 100/-, as per the terms mentioned on the Consignment Note, the claims have to be settled amicably keeping in view the business potential of the customer and Xpressbees 's image.</p>
			</li>
			<li>
			<p>iii.That in case of service failures are attributed to both the Company and the Franchisee either at the origin or destination or intermediate points, then the settlement of claims, if any, would be shared in the requisite manner based on the investigation carried out by Xpressbees as the case may be. However, in the case of dox and non-dox, the Xpressbees 's liability shall not exceed 10% of the claim amount and in no event shall Xpressbees 's liability include any special, indirect, incidental or consequential loss or damage to any customer.</p>
			</li>
			<li>
			<p>iv.Xpressbees shall not be held responsible for any loss or damage of the consignment caused due to any act of God, such as, accidents, any natural calamity, riots, civil commotion, strike, dacoity or theft, suspension of air, rail or road transportation for any reason or any other cause whatsoever beyond the control of Xpressbees. No claim for loss or damage will be entertained by Xpressbees in such events from any customer.</p>
			</li>
			<li>
			<p>v.That the Franchisee shall be responsible for taking 'Shipper's Signature' on the consignment note failing which no claims can be considered by Xpressbees and Franchisee alone shall be responsible for any claims arising out of these bookings.</p>
			</li>
		</ul>
	</li>
	<li>
		<p>c.Consumer Forum Cases: If there is failure in resolving the complaints amicably, the customers may approach the Consumer Forum:</p>
		<ul>
			<li>
			<p>i.That in such cases, it shall be the responsibility of the Franchisee to co-ordinate and attend the cases in consultation with the respective Regional or Corporate Office and Legal Advisor of Xpressbees, as the case may be, whenever any case is filed against Xpressbees or the Franchisee himself, either as a 1st party or 2nd party in the Consumer Forum.</p>
			</li>
			<li>
			<p>ii.That all Consumer Forum cases belonging to the Franchisee/Sub-Branch/Branch/AO/RO will be handled promptly by the respective Branch/AO/RO independently under intimation to and guidance from the Corporate Office who will render all assistance in identifying and selecting a legal advisor based on the requirement of the Branch/AO/RO, so that co-ordination and follow up shall be timely and effective.</p>
			</li>
			<li>
			<p>iii.That the Franchisee has to keep the respective Sub-Branch/Branch/AO/RO/ Corporate Office informed about the status of the Consumer Forum cases from time to time.</p>
			</li>
			<li>
			<p>iv.That Whenever the Consumer Forum passed an order/award in favor of the customer, it would be the responsibility of the concerned Franchisee, Branch/Regional Office to bear the cost and consequences thereof individually or collectively, as the case may be, based on the internal investigation carried out by Xpressbees. In any case, Xpressbees 's liability in case of dox and non-dox shall not be more than 10% of the amount awarded by the Consumer Forum.</p>
			</li>
		</ul>
	</li>
</ul>
<p><b>22. Anti-Bribery </b></p>
<ul>
	<li>
	<p>a.The Franchisee represents and warrants that it has not and will not directly or indirectly pay, offer, give or promise to pay or authorize the payment of any portion of the compensation or reimbursements received hereunder or any other monies or other things of value to an officer or employee of a government of any department, agency, or instrumentality thereof, an officer of employee of a public organization; any person acting in an official capacity for or on behalf of any government or department, agency, or instrumentality or public organization; any political party or official thereof; any candidate for political office; or any other person, individual or entity for taking any advantage, or engage in acts or transactions otherwise in violation of any applicable anti-bribery legislation in India, including but not limited to, Prevention of Corruption Act, 1988.</p>
	</li>
</ul>

	<p><b>23. Governing Laws and Jurisdiction</b></p>
<ul>
	<li>
	<p>a.This Agreement shall be governed and construed in accordance with the laws of India. Subject to the provisions of Clause 20 below in relation to any legal action or proceedings arising out of or in connection with this Agreement, each Party hereto irrevocably submits to the jurisdiction of courts in Pune.</p>
	</li>
</ul>

	<p><b>24. Dispute resolutions</b></p> 
<ul>
	<li>
	<p>a.In the event that any dispute arises between the Parties in connection with this Agreement, the construction of any provision of this Agreement or the rights, duties or liabilities of the Parties hereto either Party may give to the other Party written notice of the existence of a dispute and may call a meeting to resolve the same. Such meeting shall be held within seven (7) days of the date of such notice (unless otherwise agreed) and shall be attended to by the senior management of both the Parties (who have the authority to agree on action(s) to be taken) to resolve the dispute amicably.</p>
	</li>
	<li>
	<p>b.If mutual resolution cannot be reached within 7 (seven) days of such meeting, the Parties shall be at liberty to refer the dispute to the Courts at Pune only (exclusive jurisdiction) to decide all disputes and matters arising under this Agreement.</p>
	</li>
	<li>
	<p>c.The parties agree that all negotiations connected with the dispute shall be conducted in confidence and shall not be divulged to any unconnected third party.</p>
	</li>
</ul>

	<p><b>25. Force Majeure</b></p> 

<ul>
	<li>
	<p>a.In any of the Force Majeure events which is beyond the control of parties, the parties shall take reasonable means to minimize or remove the effects thereof and within the shortest reasonable time, attempt to resume performance of the obligations delayed or prevented by the Event of Force Majeure.</p>
	</li>
	<li>
	<p>b.The Franchisee shall inform the XPRESSBEES within 24 hours of occurrence of any Force Majeure events, which has caused/causing delay in performance of the obligations under this Agreement.</p>
	</li>
	<li>
	<p>c.The shipment(s) pending for delivery with Franchisee shall be taken utmost care during such events and any damage or loss to the shipment(s) will be borne by Franchisee.</p>
	</li>
	<li>
	<p>d.Franchisee will only be paid for days/services utilized/consumed by the XPRESSBEES during force majeure event.</p>
	</li>
</ul>

	<p><b>26. Entire agreement</b></p> 
<ul>
	<li>
	<p>a.This Agreement sets forth the entire Agreement and understanding between the Parties and supersedes and cancels all prior discussions and negotiations or agreements, express or implied, written or oral, between them with respect to the subject matter hereof. The Franchisee has been given an opportunity to engage the services of a legal advisor who has explained the Agreement in the language that the Franchisee understands and the Franchisee agrees and confirms to have understood the terms of the Agreement.</p>
	</li>
</ul>
	
	<p><b>27. Publicity</b></p>
<ul>
	<li>
	<p>a.The Franchisee is not allowed to advertise and publicize the above arrangement in any manner including by use of any media in any manner without prior permission of Xpressbees.</p>
	</li>
</ul>

<p><b>28. Waiver</b></p>
<ul>
	<li>
	<p>a.No provision of this Agreement shall be waived or discharged unless the waiver or discharge is agreed to in writing and signed by an authorized representative of the Parties. The failure of either Party at any time or times to require performance of any provision hereof shall in no manner affect the right at a later time to enforce the same. No waiver by either Party of the breach of any term or covenant contained in this Agreement, whether by conduct or otherwise, in any one or more instances, shall be deemed to be, or construed as, a further or continuing waiver of any such breach, or a waiver of the breach of any other term or covenant contained in this Agreement.</p>
	</li>
</ul>

<p><b>29. Severability:</b></p> 
<ul>
	<li>
	<p>a.Should any part of this Agreement be declared illegal or unenforceable, the Parties will co-operate in all the ways open to them to obtain substantially the same result or as much thereof as may be possible, including taking appropriate steps to amend, modify or alter this Agreement. If any term or provision of this Agreement shall be hereafter declared by a final adjudication of any tribunal or court of competent jurisdiction to be illegal or invalid, such adjudication shall not alter the validity or enforceability of any other term or provision unless the terms and provisions declared (by any of the Parties) shall be one expressly defined as a condition precedent or as of the essence of this Agreement, or comprising an integral part of, or inseparable from the remainder of this Agreement.</p>
	</li>
</ul>

<p><b>30. Notice:</b></p> 
<ul>
	<li>
	<p>a.Any notices or other communication required or permitted to be given under this Agreement (“Notice”) shall be written in English and shall be delivered in any of the following modes of communication: hand delivery or delivery by courier, or by registered post with acknowledgement due or transmitted by email.</p>
	</li>
</ul>

<p><b>31. Survival:</b></p> 
<ul>
	<li>
	<p>a.Clauses related to indemnity, representations and warranties, confidentiality, and any other clauses which by their nature survive, shall survive termination of the Agreement.</p>
	</li>
</ul>

	<p><b>32. Bluetooth Printer (Not Applicable in case of Delivery Franchisee)</b></p>

<ul>
	<li>
	<p>a.Franchisee shall purchase the Bluetooth Printer on its own, as per the specification of Xpressbees.</p>
	</li>
	<p><b>OR</b></p> 
	<li>
	<p>b.Xpressbees shall arrange to provide Bluetooth Printer “Printer” (S. No.) to Franchisee, strictly for the Business operation(s) of the Company.</p>
	</li>
	<li>
	<p>c.If provided by Xpressbees, the Security Deposit proposed to be collected against the usage of Printer is Rs.18,000/-(Rupees Eighteen Thousand only). The Security Deposit shall be collected in 6 monthly equal installments from the pending/outstanding bills.</p>
	</li>
	<li>
	<p>d.If provided by Xpressbees, consumables including ink cartridge & printing paper will be provided by Xpressbees along with required periodic maintenance.</p>
	</li>
	<li>
		<p>e.If provided by Xpressbees, on termination of the Agreement and subject to functioning condition of the Printer, the following value of the Printer w.r.t the term of usage will be paid by the Company to Service Provider out of the Security deposit amount paid by the Franchise for BT Printer as per Clause 28(b) above.</p>
		<ul>
			<li>
			<p>i.Upto 6 months- 75% value of the printer</p>
			</li>
			<li>
			<p>ii.Greater than 6 months and less than 1 year: 50% value of the printer</p>
			</li>
			<li>
			<p>iii.Greater than 1 year and less than 2 year-25% value of the printer</p>
			</li>
			<li>
			<p>iv.Greater than 2 year and less than 3 year-10% value of the printer</p>
			</li>
			<li>
			<p>v.Greater than 3 years- No amount will be paid by the Company</p>
			</li>
		</ul>
	</li>
	<li>
		<p>f.If provided by Xpressbees, if the Printer is lost & damage beyond repair due to willful negligence of Service Provider or any of its associate, repair cost at actual or replacement cost will be debited/recovered from Service Provider along with applicable taxes.</p>
	</li>
</ul>

<p><b>33. Either party agrees and acknowledges that Xpressbees shall at its sole discretion activate/de-activate the service states in this Agreement.</b></p>

<p align="center"><b>[Intentionally left blank]</b></p>

<p>The authorized officers of the Parties hereto have duly executed this Agreement digitally and same shall be known as the original copy of the Agreement.</p>

<p>This Agreement as of the date first above written.</p>

<p>Signed and delivered for and on behalf of:<br><b>BusyBees Logistics Solutions Private Limited</b></p>

<p>Seal & Signature</p>
<p>Name ………………………………….</p>
<p>Title…………………………………….</p>

<p>Signed and delivered for and on behalf of:
Franchisee: …………………………………………………………….</p>

<p>Seal & Signature </p>
<p>Name ………………………………….</p>
<p>Title…………………………………….</p>


<h5 align="center">Annexure A</h5>

<p><b>Standard Operating Procedure</b></p>
<p><b>System process</b></p>

<ul>
	<li>
	<p>1.Franchises ensure XB login use by authorize person only, don’t share XB login ID / Password to any other person.</p>
	</li>
	<li>
	<p>2.All Incoming & outgoing shipment needs to be scan in system; no manual process will be carried out.</p>
	</li>
	<li>
	<p>3.Require android mobile with XB updated APP.</p>
	</li>
	<li>
	<p>4.All connection must be done through system only with proper THC.</p>
	</li>
</ul>

<p><b>Booking Process</b></p> 
<ul>
	<li>
	<p>1.Before allocating any client booking to S.R. or B.A. ensure S.R. or B.A has to on boarded in system.</p>
	</li>
	<li>
	<p>2.Franchises ensure all B.A. or S.R. have Bluetooth printer with aneroid mobile & updated XB APP.</p>
	</li>
	<li>
	<p>3.Before start of any new client franchises must go thru client SOP & plan pickup accordingly.</p>
	</li>
	<li>
	<p>4.Franchises ensure all pickup done as per given cutoff & no miss pickup happen.</p>
	</li>
	<li>
	<p>5.Franchises ensure all Pick-up S.R. /B.A. must carry required asset (Bluetooth printer / Aneroid mobile /AWB black copy /Measurement tap to take L.B.H details)</p>
	</li>
	<li>
	<p>6.At the time of booking S.R. / B.A must validate pin code serviceability & client given paperwork (Invoice / E-way Bill which is assigned to XB)</p>
	</li>
	<li>
	<p>7.At the time of booking S.R. / B.A. check MPS (box) packing status if found packing not travel worthy need to informed client to change packing also same as updated to branch In-charge for further process.</p>
	</li>
	<li>
	<p>8.Franchises must ensure actual weight and L.B.H. written on the AWB copy.</p>
	</li>
	<li>
	<p>9.After pickup done franchises has to do complete booking system entry with correct email details.</p>
	</li>
	<li>
	<p>10.Franchises to dispatch all shipment along with schedule cut-off with proper route THC.</p>
	</li>
	<li>
	<p>11.Also check E-way Part B updated with correct vehicle no.</p>
	</li>
</ul>

<h5 align="center">Annexure B</h5>  

<p><b>Commercials</b></p>
<p>XPRESSBEES shall pay the Franchisee as per the details mentioned hereunder:</p>
<ul>
	<li>
	<p>a)The table “Rate Matrix” explains the total charges payable by XPRESSBEES to the Franchisee for its Services</p>
	</li>
	<li>
	<p>b)XpressBees shall only be liable to pay the Franchisee for the successful Pickup & Delivery of the shipment / consignment and not for attempts or re-attempt(s).</p>
	</li>
	<li>
	<p>c)Additional Cost, if any, must be approved on daily basis or within 24 hours for exception Cases and must be Closed within same month & before billing. Once billing is done, no further Claims will be accepted.</p>
	</li>
	<li>
	<p>d)Below mentioned commission/charges are inclusive of fuel, maintenance, manpower, loading & unloading, etc.</p>
	</li>
	<li>
	<p>e)These Commercials are subject to all the terms and conditions of the agreement.</p>
	</li>
	<li>
	<p>f)For Mathadi / Varai Charges, wherever applicable, prior approval needs to be taken from the Ops Head of XpressBees.</p>
	</li>
</ul>

<p align="center"><b>Rate Matrix</b></p>
<table style="width: 100%;padding: 5px;border-collapse: collapse;">
	<thead>
		<tr>
			<th style="text-align:center;border: 1px solid black;">Franchisee Commission –</th>
			<th style="text-align:center;border: 1px solid black;">Structure</th>
			<th style="text-align:center;border: 1px solid black;"></th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td style="text-align:center;border: 1px solid black;">Pay & Service</td>
			<td style="text-align:center;border: 1px solid black;">Booking Commission on Basic Freight</td>
			<td style="text-align:center;border: 1px solid black;">Delivery commission on Actual Weight</td>
		</tr>
		<tr>
			<td style="text-align:center;border: 1px solid black;">Mode</td>
			<td style="text-align:center;border: 1px solid black;">Commission in %</td>
			<td style="text-align:center;border: 1px solid black;">Commission in Rs.</td>
		</tr>
		<tr>
			<td style="text-align:center;border: 1px solid black;">TBB/PAID/TO-PAY For Consignments upto 2000 Kgs</td>
			<td style="text-align:center;border: 1px solid black;"></td>
			<td style="text-align:center;border: 1px solid black;">Rs.</td>
		</tr>
		<tr>
			<td style="text-align:center;border: 1px solid black;">For Consignments weighing more than 2000 Kgs</td>
			<td style="text-align:center;border: 1px solid black;">For any additional weight above 2000kgs, Rate will be 75% of the base rate</td>
			<td style="text-align:center;border: 1px solid black;">For any additional weight above 2000kgs, Rate will be 75% of the base rate</td>
		</tr>
	</tbody>
</table>

<br>
<p><b>Billing Cycle and Bill Submission Process</b></p>

<ul>
	<li><p>a)Billing Cycle shall be Monthly, that is, Monthly Bills needs to be raised by the Franchisee.</p>
	</li>
	<li><p>b)All bills must be complete and accurate and should be submitted along with necessary supporting documents.</p>
	</li>
	<li><p>c)All bills shall be paid after 30 (thirty) days from date of receipt of bills.</p></li>
</ul>

<h5 align="center"> Annexure C</h5>

<p align="center"></b>Service Levels and Penalties</b></p>

<ul>
	<li>
	<p>1.100% of the Pick-Ups Allotted & 97% of the Attempts must be done on the Schedule Date.</p>
	</li>
	<li>
	<p>2.If there is any Late Delivery or incorrect Update of Non-Delivery Reason by the Franchisee, then Xpressbees reserves the right to deduct the Service Charges payable to the Franchisee for those Consignments from the Monthly Service Charges due to the Franchisee.</p>
	</li>
	<li>
	<p>3.If there is any missed Pick-Up by the Franchisee, then a Penalty of Rs.500/- (Rupees Five Hundred Only) will be imposed on the Franchisee by the XpressBees except Force Majeure Cases or for Shipper Reasons.</p>
	</li>
	<li>
	<p>4.If any Consignment is lost or damaged or pilfered by the Franchisee or the Staff of the Franchisee, then XpressBees will deduct the Value of the Material from the Service Charges of the Franchisee & Franchisee will not object to the same.</p>
	</li>
	<li>
	<p>5.XpressBees will deduct an equivalent amount from the Franchisee if the Client / Customer deduct such amount from XpressBees, which is due to or result of any act of the Franchisee.</p>
	</li>
	<li><p>6.All Drivers need to carry the following documents:</p>
		<ol>
			<li><p>Original Driving License</p></li>
			<li><p>Original Registration Certificate of Vehicles</p></li>
			<li><p>Comprehensive Valid Insurance Certificate</p></li>
			<li><p>Pollution Control Certificate</p></li>
			<li><p>Permit & Vehicle Fitness Certificate</p></li>
		</ol>
	</li>
</ul>

<h5 align="center">Documents Required (mandatory) – </h5> 
<p><b>For company and LLP</b></p>
<ul>
	<li>
	<p>1.Certificate of Incorporation (Company)/ LLP Registration</p>
	</li>
	<li>
	<p>2.Proof of Business (Firm)</p>
	</li>
	<li>
	<p>3.PAN card</p>
	</li>
	<li>
	<p>4.TAN</p>
	</li>
	<li>
	<p>5.GST Registration</p>
	</li>
	<li>
	<p>6.Cancel Cheque</p>
	</li>
	<li>
	<p>7.Address Proof (Registered office Address and Corporate office Address_</p>
	</li>
	<li>
	<p>8.Board Resolution passed in the name of Authorized Signatory (Company).</p>
	</li>
	<li>
	<p>9.Vendor Registration form.</p>
	</li>
</ul>

<p>
<b>For Partnership Firm</b>
</p>

<ul>
	<li><p>1.Proof of Business (Firm)</p>
	</li>
	<li>
	<p>2.PAN card</p>
	</li>
	<li>
	<p>3.TAN</p>
	</li>
	<li>
	<p>4.GST Registration</p>
	</li>
	<li>
	<p>5.Cancel Cheque</p>
	</li>
	<li>
	<p>6.Address Proof/ Place of business</p>
	</li>
	<li>
	<p>7.Partner/Authorised Signatory details [Name/designation/PAN card (Document and PAN)/Address with proof (Document and Address].</p>
	</li>
</ul>

<p><b>For Proprietorship firm</b></p> 

<ul>
	<li>
	<p>1.Proof of Business (Firm)</p>
	</li>
	<li>
	<p>2.PAN card</p>
	</li>
	<li>
	<p>3.TAN</p>
	</li>
	<li>
	<p>4.GST Registration</p>
	</li>
	<li>
	<p>5.Cancel Cheque</p>
	</li>
	<li>
	<p>6.Address Proof/ Place of business</p>
	</li>
	<li>
	<p>7.Proprietor details (Name/PAN/Address with  proof).</p>
	</li>
	<li>
	<p>8.Reference letter for External Reference</p>
	</li>
</ul>

	<p><b>For Individual</b></p>
	<ul>
		<li>
		<p>1.PAN Card</p>
		</li>
		<li>
		<p>2.Aadhar Card</p>
		</li> 
		<li>
		<p>3.Driving license/ Voter ID/ Passport (Address Proof)</p>
		</li> 
		<li>
		<p>4.Cancel Cheque</p>
		</li>
		<li>
		<p>5.Reference letter for External Reference</p>
		</li>
		<li>
		<p>6.GSTN and GST Registration, if available Pls. attach Vendor Registration form as well with this agreement.</p>
		</li>
	</ul>
</div>