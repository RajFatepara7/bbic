<div style="padding: 150px 10px 0px 10px;text-align:justify;">
    <div class="row">
        <div class="col-12" style="font-size: 12px;">

            <table class="table top-table" style="margin-top:0px;">
                <tr>
                    <td><b>Ref: BB/HR/AL/23-24/001</b></td>
                </tr>
                <tr>
                    <td style="text-indent:30px; width:25%;"><b>Mr. /Mrs. <?= $empData->emp_name ?></b></td>
                    <td style="width:25%;"></td>
                    <td style="width:25%;text-align:right;"><b> Date : <?= date('j<\s\up>S</\s\up> M Y') ?></b></td>
                </tr>
                <tr>
                    <td style="text-indent:30px; width:25%;"><b>Address:</b> <?= implode("<br>", explode(",", $empData->emp_address)) ?> <br>PH : <?= $empData->emp_contact ?></td>
                </tr>
            </table>

            <h2 class="text-center" style="font-size:18px;letter-spacing:1px;"><b><u>Subject: Letter of Employment</u></b></h2>
            <p style="text-indent:30px;"><b>Dear </b><?= $empData->emp_name ?>,</p>

            <p style="text-indent:30px;">Following our recent discussions, we are pleased to extend to you this offer of employment with B.B. Investment Casting, a company incorporated under the Companies Act, 1956, subject to the conditions and terms as set out below letter:</p>
            <p><b>1. <u>Joining Date</u></b></p>
            <p style="text-indent:30px;">As per our records, your date of joining will be <b><?= formatDate($empData->emp_joining_date) ?></b></p>

            <p><b>2. <u>Job Title</u></b></p>
            <p style="text-indent:30px;">You will be employed as <b><?= $empData->title ?></b> and or in such other position(s) as the Company may designate from time to time. Your duties may include, but may not be limited to; duties usually associated with the position(s) at <b><?= $empData->name; ?></b> be transferable in whole or in part to any of our sites/locations in India.</p>

            <p><b>3. <u>Duration of Employment</u></b></p>
            <p style="text-indent:30px;">Your employment will commence upon the joining date set forth in Paragraph 1 and continue until terminated by either party in accordance with Paragraph 13.</p>
            <p style="text-indent:30px;">Subject to Paragraph 13, you will be employed on a probationary basis for an initial period of 6 months. Based on the Company’s view of your performance, you will be deemed confirmed.</p>
            <p style="text-indent:30px;">RETAIN FOR NON-WORKMEN ONLY: Furthermore, your probation may be extended based on your performance.</p>

            <p><b>4. <u>Compensation</u></b></p>
            <p style="text-indent:30px;">You will be eligible for a gross salary CTC of Rs.<b><?= $empData->org_gross_pay; ?></b>  CTC per month from the Company. Such compensation received by you will be subject to tax deduction at source, as applicable under the provisions of the Income-tax Act, 1961 (“IT Act”) and the Rules made there under and such other statutory deductions, as applicable</p>

            <p><b>5. <u>Taxation</u></b></p>
            <p style="text-indent:30px;">The tax liability arising in respect of the exercise of employment will be borne solely by you. The Company will only be responsible for withholding taxes from the compensation and any perquisites and allowances paid/provided to you and depositing the same to the credit of the Central Government in accordance with the provisions of the IT Act, and the Rules made there under.</p>

            <p><b>6. <u>Hours of Work</u></b></p>
            <p style="text-indent:30px;">Your hours of work will be determined by the Company in accordance with the needs of its business and Company policy. The Company reserves the right to alter your work hours and/or work days including, without limitation, the time(s) you start and/or conclude work on a given day(s).  In the event such alteration is in the Company’s opinion material, we will provide you a minimum twenty-four hours’ notice thereof whenever possible</p>

            <p><b>7. <u>Leave Entitlement</u></b></p>
            <p style="text-indent:30px;">In each calendar year, you are entitled to the public holidays applicable as per company regulations in region.   Not with standing anything to the contrary in this Agreement, the Company may require you to work on one or more designated public holidays based on the needs of the Company or its clients, as determined by the Company.</p>

            <p><b>8. <u>Sickness</u></b></p>
            <p style="text-indent:30px;">If you are unable to attend work due to sickness or other incapacity, you must forthwith notify your immediate superior of the reason for your absence and the date when you expect to return to work.  Any absence in excess of three days must be supported by a certificate from a registered medical practitioner.</p>

            <p><b>9. <u>Retirement</u></b></p>
            <p style="text-indent:30px;">As per the Indian Labor Law and in compliance with Aravon Policy the age for retirement will be 60 years.</p>

            <p><b>10. <u>Exclusive Services</u></b></p>
            <p style="text-indent:30px;">(a)  During the continuance of your employment with the Company, you shall devote the whole of your time, attention and abilities to the business and affairs of the Company.
            <p style="text-indent:30px;">(b)  You shall not, at any time, during the period of your employment hereunder, directly or indirectly, be employed, engaged, concerned or interested in any other employment whatsoever either alone or jointly with any other person in any manner whatsoever. </p>

            <p><b>11. <u>Termination </u></b></p>
            <p style="text-indent:30px;">(a)	During your probationary period, your employment may be terminated By the company OR by you upon giving 1 month prior written notice
            <p style="text-indent:30px;">(b)	At all other times, your employment may be terminated by either party upon 1 month’s notice in writing failing to which your 1 month salary will be deducted as notice period.
            <p style="text-indent:30px;">(c) Notwithstanding anything to the contrary in this Agreement, the Company may terminate your employment forthwith by notice (or may suspend you from employment without pay), for one or more of the following reasons:</p>
            <p style="text-indent:30px;">(i) You commit any breach of the terms, conditions, or stipulations contained in this Agreement; or</p>
            <p style="text-indent:30px;">(ii) You willfully disobey a lawful or reasonable order; or </p>
            <p style="text-indent:30px;">(iii) You conduct yourself in a way inconsistent with the due and faithful discharge of your duties; or </p>
            <p style="text-indent:30px;">(iv) You are guilty of fraud or dishonesty or misconduct; or</p> 
            <p style="text-indent:30px;">(v) You habitually neglect your duties; or</p>
            <p style="text-indent:30px;">(vi) You violate the Company’s Business Conduct Policy; or</p>
            <p style="text-indent:30px;">(vii) You are absent from work for a period of 5 days or more without the prior written permission of the Company, except as may otherwise be permitted expressly by this Agreement and/or in the Company’s Business Conduct Policy; or</p>
            <p style="text-indent:30px;">(viii)	You are guilty of conduct which brings or is likely to bring you or the Company or any associated company into disrepute; or </p>
            <p style="text-indent:30px;">(ix)	On any other grounds on which the Company would be entitled to terminate your employment forthwith under applicable law.</p>
            <p style="text-indent:30px;">(d)	For the avoidance of doubt, the Company’s right to terminate your employment above shall be nonexclusive and without limitation to such other rights and remedies as may be available to the Company under Agreement or at law. The Company reserves the right to require you not to attend work and/or not to undertake some or all of your duties of employment during any period, provided that, for the avoidance of doubt, the Company shall continue to pay your salary and any contractual benefits whilst you remain employed with the Company, except as otherwise specified in Paragraph 13(c) with respect to suspension without pay.</p>


            <p><b>12. <u>Amendment</u></b></p>
            <p style="text-indent:30px;">The terms contained in this Agreement may be amended or modified by the Company from time to time by written intimation to you.</p>

            <p><b>13. <u>Confidentiality</u></b></p>
            <p style="text-indent:30px;">(a) You shall observe utmost confidentiality and secrecy of any and all information received by you or entrusted to you in the course of your employment and you shall at all times, whether during or after the termination of your employment hereunder, act with utmost fidelity and not disclose or divulge such information to a third party or make use of such information for your own benefit.</p>
            <p style="text-indent:30px;">(b) Upon termination of your employment, you will immediately surrender to the Company all confidential and proprietary information of the Company and/or its associated companies including, without limitation, any copies thereof, in all formats and mediums.</p> 
            <p style="text-indent:30px;">(c) You will not reproduce, store in a retrieval system or transmit in any form or by any means, electronic, mechanical, photocopying, recording, scanning or otherwise, any copyrighted material which is the property of the Company or any of its affiliated companies for your own benefit or for the benefit of any third party.</p>
            <p style="text-indent:30px;">(d) In `case of any breach or default by you of the obligations contained in this Paragraph 13, this Agreement may be terminated by the Company with immediate effect and the Company may seek any other remedies for such breach or default permitted by law.</p>

            <p><b>14. <u>Non-Competition </u></b></p>
            <p style="text-indent:30px;">You hereby covenant that you shall not, during the term of your employment and for the period of 6 months thereafter, either alone or jointly with or on behalf of any others, directly or indirectly in connection with the carrying on of any business in competition with the Company do business with any supplier, customer, client, broker, agent or consultant with whom the Company and/or its associated companies had dealings during the course of your employment.</p>

            <p><b>15. <u>Non-Competition </u></b></p>
            <p style="text-indent:30px;">You hereby covenant that during your employment with the Company and for a period of 6 months thereafter, you shall not, directly or indirectly, solicit or entice away, or endeavor to solicit or entice away, from the Company and/or any associated company, any employees of the Company and/or any associated company whether or not such person would commit a breach of his contract of employment by doing so.</p>

            <p><b>16. <u>Compliance with the Company’s Business Conduct Policy </u></b></p>
            <p style="text-indent:30px;">You have read and understood the requirements of the Company’s Business Conduct Policy and agree to act in compliance with such policy (including any modifications or amendments thereto) at all times.  Any willful default of the policy will at the Company’s option result in disciplinary action, which may include actions up to and including summary dismissal with immediate effect without any salary in lieu of for the same.</p>

            <p><b>17. <u>Intellectual Property Rights</u></b></p>
            <p style="text-indent:30px;">(a) All intellectual property rights including but not limited to inventions, designs, ideas, concepts, processes, products, methods and improvements, or portions thereof, which will be developed or otherwise made by you alone or jointly with others (whether or not also employed by the Company and/or any associated company) during the course of your employment with the Company (whether or not developed during your regular working hours or on the Company’s premises) and in any way concerning the activities of the Company and/or any associated company or (the “Intellectual Property Rights”) shall be the sole property of the Company.</p>
            <p style="text-indent:30px;">(b) To the extent that the Company is not otherwise vested with all of the Intellectual Property Rights, you agree to assign free-of-charge to the Company absolutely all of your right, title and interest in the Intellectual Property Rights throughout the world.  You irrevocably waive all rights to which you may be entitled as the author of any of the Intellectual Property Rights.</p> 
            <p style="text-indent:30px;">(c) At the request of the Company, you shall during and after your employment with the Company do and execute, or arrange for the doing and executing of, each necessary act, document and thing to vest the Intellectual Property Rights in the Company absolutely, pending which you shall hold such rights on trust for the Company</p>

            <p><b>18. <u>Uniforms</u></b></p>
            <p style="text-indent:30px;">Upon joining, you will be given 2 set of uniforms which is expected to be maintained by you for a minimum one-year period. After completion of one year service, a fresh set of uniform may be issued depending upon the requirement. The Company shall be the sole decision maker of when the new set of uniform has to be reissued.<br>You will be responsible for the maintenance /loss / wear and tear of this uniform. In case of Loss of uniform, you will be issued a new uniform on payment of the cost of the uniform.</p>

            <p><b>19. <u>Return of Company Property and Information</u></b></p>
            <p style="text-indent:30px;">Not later than 10 days following the date of termination of your employment, you shall deliver to the Company at your sole cost and expense and in good condition (ordinary wear and tear excepted) all equipment, other property, materials, data, and other information furnished to you by or on behalf of the Company and/or its associated companies, including, without limitation and as applicable, any and all keys, passes, identification badges, uniforms, tools, cash clearance, supplies, cellular telephones and other communications devices, computers, correspondence, discs, zip drives, tapes, drawings, notes, plans, and other files, documents, data, and information of whatsoever nature, as well as any and all copies thereof.  Should you fail to return any such items to the Company within the aforesaid 10-day period, the Company reserves the right to charge you the full replacement costs for such items, which amount shall be immediately due and payable by you upon our demand, and to take such other action(s), legal or otherwise, as may be necessary and appropriate to enforce the Company’s rights hereunder.  In such a case the company also reserves the right to hold your Full and Final payment. Additionally, your failure to return the items and/or to pay the amounts prescribed by this Paragraph 20 may, among other things, result in the imposition of collections charges, reasonable attorneys’ fees, and interest.</p>
           
            <p><b>20. <u>Miscellaneous</u></b></p>
            <p style="text-indent:30px;">This Agreement shall supersede the terms of any and all previous employment agreements between the parties, if any.<br>Matters which are not addressed by any of the clauses above will be dealt with in the manner provided in the Company’s policies and procedures existing from time to time. This Agreement shall be governed by and construed in accordance with the laws of India.  Disputes, if any, will be subject to the jurisdiction of the Gujarat High Court.</p> 
            
            <p style="text-indent:30px;"><b><u>Should you accept this Agreement, please sign the enclosed copy and return all pages thereof to the undersigned.</u></b>  Your signature will be taken as your understanding and acceptance of all terms and conditions set out in this Agreement (including, without limitation, the terms of the referenced policies of the Company, any or all of which may be amended by the Company from time to time), which will govern your service with the Company.</p><br>

            <p>For, <b><?= $companyInfo->company_name ?></b></p><br><br>
            <p>________________________</p>
            <p>Authorized Signatory</p>

            <p style="text-indent:30px;"> I have read, understood and agree to the terms and conditions as set forth in this offer letter and the annexure to the same. </p>
           
            <table class="table top-table" style="margin-top:0px;">
                <tr>
                    <td style="width:40%;" class="text-left"><b>Date:</b>_______________________________</td>
                    <th style="width:60%;"><u><?= $empData->emp_name ?></u></th>
                </tr>
                <tr>
                    <td style="width:40%;" class="text-left"></td>
                    <th style="width:60%;">Employee Name </th>
                </tr>
            </table>
            <br>
            <table class="table top-table" style="margin-top:0px;">
                <tr>
                    <td style="width:40%;" class="text-left"><b>Location:</b>_______________________________</td>
                    <th style="width:60%;">________________________________________</th>
                </tr>
                <tr>
                    <td style="width:40%;" class="text-left"></td>
                    <th style="width:60%;">Employee Signature</th>
                </tr>
            </table>

        </div>
    </div>
</div>
