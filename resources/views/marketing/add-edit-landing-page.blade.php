@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="main-content">
        <div class="page-content">
            <div class=" ">
                <div class="col-md-12 col-xl-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title" style=" margin-top:0px; overflow:hidden;">Edit Landing Page<div
                                    class="float-right">
                                    <a href="display.html?ga=landingpages"><button type="button"
                                            class="btn btn-primary btn-lg waves-effect waves-light"
                                            style="margin-bottom:10px;">Back</button></a>
                                </div>
                            </h4>
                            <div class=" ">
                                <form action="frmaction.html" method="post" enctype="multipart/form-data"
                                    name="addeditfrm" target="actoinfrm" id="addeditfrm">
                                    <div class=" ">
                                        <div class="col-lg-12">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="row" style="padding: 5px; margin: 5px; border: 1px solid #ddd; padding-top: 12px; border-radius: 4px;">
                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Template Name</label>
                                                                <input type="text" class="form-control redborder"
                                                                    id="name" name="name" value="test">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Banner (1500px - 500px)
                                                                    <a href="package_image/179697505118466336711796370251.jpg"
                                                                        target="_blank"><strong>View
                                                                            Banner</strong></a></label>
                                                                <input name="banner" type="file"
                                                                    class="custom-file-input" id="banner"
                                                                    style="opacity: 1;">
                                                                <input name="bannerold" type="hidden"
                                                                    value="179697505118466336711796370251.jpg">
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Banner Heading</label>
                                                                <input type="text" class="form-control redborder"
                                                                    id="bannerHeading" name="bannerHeading"
                                                                    value="">
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Banner
                                                                    Subheading</label>
                                                                <input type="text" class="form-control redborder"
                                                                    id="bannerSubHeading" name="bannerSubHeading"
                                                                    value="">
                                                            </div>
                                                        </div>


                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Enquiry Heading</label>
                                                                <input type="text" class="form-control redborder"
                                                                    id="enquiryHeading" name="enquiryHeading"
                                                                    value="">
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Enquiry
                                                                    Subheading</label>
                                                                <input type="text" class="form-control redborder"
                                                                    id="enquirySubHeading" name="enquirySubHeading"
                                                                    value="">
                                                            </div>
                                                        </div>


                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Contact Number</label>
                                                                <input type="text" class="form-control redborder"
                                                                    id="contactNumber" name="contactNumber"
                                                                    value="">
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Email Id</label>
                                                                <input type="text" class="form-control redborder"
                                                                    id="emailId" name="emailId" value="">
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Address</label>
                                                                <input type="text" class="form-control redborder"
                                                                    id="address" name="address" value="">
                                                            </div>
                                                        </div>



                                                        <div class="col-lg-7">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Main Heading</label>
                                                                <input type="text" class="form-control redborder"  id="mainHeading" name="mainHeading" value="">
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-5">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">URL (Slug) - <span style="text-transform:none;"></span></label>
                                                                <input type="text" class="form-control redborder" id="pageURL" name="pageURL" value=""  placeholder="Eg. my-goa-packages">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-12">

                                                            <div class="form-group">
                                                                <label for="validationCustom02">Description</label>
                                                                <textarea name="description" id="descriptionsss" style="height:100px; width:100%; padding:10px;"></textarea>
                                                            </div>

                                                        </div>
                                                        <div class="col-lg-12">
                                                            <div class="form-group">
                                                                <div style="border:1px solid #ddd;">
                                                                    <div style="padding:15px; background-color:#F7F7F7; border-bottom:1px solid #ddd; font-size:15px; font-weight:700; position:relative;">
                                                                        Selected Packages
                                                                        <input name="packages" id="selectedpackageslist" type="hidden" value="2319,7964,5304,5354,5301,5333,5333,">

                                                                        <button type="button" class="btn btn-primary btn-lg waves-effect waves-light" style="margin-bottom: 10px; position: absolute; right: 10px; top: 10px;"
                                                                            onclick="loadpop('Select Package',this,'800px')" data-toggle="modal"  data-target=".bs-example-modal-center" popaction="action=selectpackage">+ Select Package</button>
                                                                    </div>
                                                                    <div style="padding:15px;"
                                                                        id="load_packages_landingpage">
                                                                        <table class="table table-hover mb-0">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Title</th>
                                                                                    <th>
                                                                                        <div align="center">Duration
                                                                                        </div>
                                                                                    </th>
                                                                                    <th>Price</th>
                                                                                    <th width="15%">By</th>
                                                                                    <th width="1%">
                                                                                        <div align="center"></div>
                                                                                    </th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td>
                                                                                        <a href="display.html?ga=itineraries&amp;view=1&amp;id=102319" target="_blank">
                                                                                            <table border="0" cellpadding="0" cellspacing="0" class="addbynewbadges">
                                                                                                <tbody>
                                                                                                    <tr>
                                                                                                        <td colspan="2" style="padding-right:10px !important;">
                                                                                                            <img src="http://localhost:8081/project/I2ACrm/staging/package_image/bali1704356336.png"
                                                                                                                width="64" height="46">
                                                                                                        </td>
                                                                                                        <td> Mr.
                                                                                                            Geetharaj
                                                                                                            Bali 5N/6D
                                                                                                            Mr.
                                                                                                            Geetharaj
                                                                                                            Bali 5N/6D
                                                                                                            <div
                                                                                                                style="color:#999999; font-size:10px; margin-top:2px;">
                                                                                                                ID:
                                                                                                                102319 -
                                                                                                                Bali
                                                                                                                &nbsp;|&nbsp;
                                                                                                                2
                                                                                                                Adult(s)
                                                                                                                - 0
                                                                                                                Child(s)
                                                                                                            </div>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </a>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div align="center">6 Days
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>148,564 </td>
                                                                                    <td width="15%">
                                                                                        <table border="0"
                                                                                            cellpadding="0"
                                                                                            cellspacing="0"
                                                                                            class="addbynewbadges">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <td colspan="2">
                                                                                                        <div
                                                                                                            class="listnameicon">
                                                                                                            S</div>
                                                                                                    </td>
                                                                                                    <td>Sunil</td>
                                                                                                </tr>

                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                    <td width="1%">
                                                                                        <div align="center"><a
                                                                                                class="dropdown-item neweditpan"
                                                                                                onclick="removepack('2319');"><i
                                                                                                    class="fa fa-trash-o"
                                                                                                    aria-hidden="true"></i></a>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>
                                                                                        <a href="display.html?ga=itineraries&amp;view=1&amp;id=107964"
                                                                                            target="_blank">
                                                                                            <table border="0"
                                                                                                cellpadding="0"
                                                                                                cellspacing="0"
                                                                                                class="addbynewbadges">
                                                                                                <tbody>
                                                                                                    <tr>
                                                                                                        <td colspan="2"
                                                                                                            style="padding-right:10px !important;">
                                                                                                            <img src="http://localhost:8081/project/I2ACrm/staging/package_image/bali1704356336.png"
                                                                                                                width="64"
                                                                                                                height="46">
                                                                                                        </td>
                                                                                                        <td> Bali 3N/4D
                                                                                                            - Duplicate
                                                                                                            Bali 3N/4D -
                                                                                                            Duplicate
                                                                                                            <div
                                                                                                                style="color:#999999; font-size:10px; margin-top:2px;">
                                                                                                                ID:
                                                                                                                107964 -
                                                                                                                Bali
                                                                                                                &nbsp;|&nbsp;
                                                                                                                2
                                                                                                                Adult(s)
                                                                                                                - 0
                                                                                                                Child(s)
                                                                                                            </div>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </a>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div align="center">4 Days
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>39,400 </td>
                                                                                    <td width="15%">
                                                                                        <table border="0"
                                                                                            cellpadding="0"
                                                                                            cellspacing="0"
                                                                                            class="addbynewbadges">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <td colspan="2">
                                                                                                        <div
                                                                                                            class="listnameicon">
                                                                                                            A</div>
                                                                                                    </td>
                                                                                                    <td>Anjana</td>
                                                                                                </tr>

                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                    <td width="1%">
                                                                                        <div align="center"><a
                                                                                                class="dropdown-item neweditpan"
                                                                                                onclick="removepack('7964');"><i
                                                                                                    class="fa fa-trash-o"
                                                                                                    aria-hidden="true"></i></a>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>
                                                                                        <a href="display.html?ga=itineraries&amp;view=1&amp;id=105304"
                                                                                            target="_blank">
                                                                                            <table border="0"
                                                                                                cellpadding="0"
                                                                                                cellspacing="0"
                                                                                                class="addbynewbadges">
                                                                                                <tbody>
                                                                                                    <tr>
                                                                                                        <td colspan="2"
                                                                                                            style="padding-right:10px !important;">
                                                                                                            <img src="http://localhost:8081/project/I2ACrm/staging/package_image/bali1704356336.png"
                                                                                                                width="64"
                                                                                                                height="46">
                                                                                                        </td>
                                                                                                        <td> Bali 5N/6D
                                                                                                            - Santika
                                                                                                            Siligita
                                                                                                            Nusa Dua
                                                                                                            Bali Hotel
                                                                                                            Bali 5N/6D -
                                                                                                            Santika
                                                                                                            Siligita
                                                                                                            Nusa Dua
                                                                                                            Bali Hotel
                                                                                                            <div
                                                                                                                style="color:#999999; font-size:10px; margin-top:2px;">
                                                                                                                ID:
                                                                                                                105304 -
                                                                                                                Bali
                                                                                                                &nbsp;|&nbsp;
                                                                                                                8
                                                                                                                Adult(s)
                                                                                                                - 0
                                                                                                                Child(s)
                                                                                                            </div>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </a>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div align="center">6 Days
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>227,942 </td>
                                                                                    <td width="15%">
                                                                                        <table border="0"
                                                                                            cellpadding="0"
                                                                                            cellspacing="0"
                                                                                            class="addbynewbadges">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <td colspan="2">
                                                                                                        <div
                                                                                                            class="listnameicon">
                                                                                                            S</div>
                                                                                                    </td>
                                                                                                    <td>Suchita</td>
                                                                                                </tr>

                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                    <td width="1%">
                                                                                        <div align="center"><a
                                                                                                class="dropdown-item neweditpan"
                                                                                                onclick="removepack('5304');"><i
                                                                                                    class="fa fa-trash-o"
                                                                                                    aria-hidden="true"></i></a>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>
                                                                                        <a href="display.html?ga=itineraries&amp;view=1&amp;id=105354"
                                                                                            target="_blank">
                                                                                            <table border="0"
                                                                                                cellpadding="0"
                                                                                                cellspacing="0"
                                                                                                class="addbynewbadges">
                                                                                                <tbody>
                                                                                                    <tr>
                                                                                                        <td colspan="2"
                                                                                                            style="padding-right:10px !important;">
                                                                                                            <img src="http://localhost:8081/project/I2ACrm/staging/package_image/bali1704356336.png"
                                                                                                                width="64"
                                                                                                                height="46">
                                                                                                        </td>
                                                                                                        <td> Bali 5N/6D
                                                                                                            - Mercure
                                                                                                            Bali Nusa
                                                                                                            Dua Hotel
                                                                                                            Bali 5N/6D -
                                                                                                            Mercure Bali
                                                                                                            Nusa Dua
                                                                                                            Hotel<div
                                                                                                                style="color:#999999; font-size:10px; margin-top:2px;">
                                                                                                                ID:
                                                                                                                105354 -
                                                                                                                Bali
                                                                                                                &nbsp;|&nbsp;
                                                                                                                8
                                                                                                                Adult(s)
                                                                                                                - 0
                                                                                                                Child(s)
                                                                                                            </div>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </a>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div align="center">6 Days
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>231,941 </td>
                                                                                    <td width="15%">
                                                                                        <table border="0"
                                                                                            cellpadding="0"
                                                                                            cellspacing="0"
                                                                                            class="addbynewbadges">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <td colspan="2">
                                                                                                        <div
                                                                                                            class="listnameicon">
                                                                                                            A</div>
                                                                                                    </td>
                                                                                                    <td>Anjali</td>
                                                                                                </tr>

                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                    <td width="1%">
                                                                                        <div align="center"><a
                                                                                                class="dropdown-item neweditpan"
                                                                                                onclick="removepack('5354');"><i
                                                                                                    class="fa fa-trash-o"
                                                                                                    aria-hidden="true"></i></a>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>
                                                                                        <a href="display.html?ga=itineraries&amp;view=1&amp;id=105301"
                                                                                            target="_blank">
                                                                                            <table border="0"
                                                                                                cellpadding="0"
                                                                                                cellspacing="0"
                                                                                                class="addbynewbadges">
                                                                                                <tbody>
                                                                                                    <tr>
                                                                                                        <td colspan="2"
                                                                                                            style="padding-right:10px !important;">
                                                                                                            <img src="http://localhost:8081/project/I2ACrm/staging/package_image/bali1704356336.png"
                                                                                                                width="64"
                                                                                                                height="46">
                                                                                                        </td>
                                                                                                        <td> Bali 5N/6D
                                                                                                            - Mercure
                                                                                                            Bali Nusa
                                                                                                            Dua Hotel
                                                                                                            Bali 5N/6D -
                                                                                                            Mercure Bali
                                                                                                            Nusa Dua
                                                                                                            Hotel<div
                                                                                                                style="color:#999999; font-size:10px; margin-top:2px;">
                                                                                                                ID:
                                                                                                                105301 -
                                                                                                                Bali
                                                                                                                &nbsp;|&nbsp;
                                                                                                                8
                                                                                                                Adult(s)
                                                                                                                - 0
                                                                                                                Child(s)
                                                                                                            </div>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </a>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div align="center">6 Days
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>231,941 </td>
                                                                                    <td width="15%">
                                                                                        <table border="0"
                                                                                            cellpadding="0"
                                                                                            cellspacing="0"
                                                                                            class="addbynewbadges">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <td colspan="2">
                                                                                                        <div
                                                                                                            class="listnameicon">
                                                                                                            S</div>
                                                                                                    </td>
                                                                                                    <td>Suchita</td>
                                                                                                </tr>

                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                    <td width="1%">
                                                                                        <div align="center"><a
                                                                                                class="dropdown-item neweditpan"
                                                                                                onclick="removepack('5301');"><i
                                                                                                    class="fa fa-trash-o"
                                                                                                    aria-hidden="true"></i></a>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>
                                                                                        <a href="display.html?ga=itineraries&amp;view=1&amp;id=105333"
                                                                                            target="_blank">
                                                                                            <table border="0"
                                                                                                cellpadding="0"
                                                                                                cellspacing="0"
                                                                                                class="addbynewbadges">
                                                                                                <tbody>
                                                                                                    <tr>
                                                                                                        <td colspan="2"
                                                                                                            style="padding-right:10px !important;">
                                                                                                            <img src="http://localhost:8081/project/I2ACrm/staging/package_image/bali1704356336.png"
                                                                                                                width="64"
                                                                                                                height="46">
                                                                                                        </td>
                                                                                                        <td> Bali 5N/6D
                                                                                                            - Without
                                                                                                            Hotel Bali
                                                                                                            5N/6D -
                                                                                                            Without
                                                                                                            Hotel <div
                                                                                                                style="color:#999999; font-size:10px; margin-top:2px;">
                                                                                                                ID:
                                                                                                                105333 -
                                                                                                                Bali
                                                                                                                &nbsp;|&nbsp;
                                                                                                                8
                                                                                                                Adult(s)
                                                                                                                - 0
                                                                                                                Child(s)
                                                                                                            </div>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </a>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div align="center">6 Days
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>125,800 </td>
                                                                                    <td width="15%">
                                                                                        <table border="0"
                                                                                            cellpadding="0"
                                                                                            cellspacing="0"
                                                                                            class="addbynewbadges">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <td colspan="2">
                                                                                                        <div
                                                                                                            class="listnameicon">
                                                                                                            S</div>
                                                                                                    </td>
                                                                                                    <td>Suchita</td>
                                                                                                </tr>

                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                    <td width="1%">
                                                                                        <div align="center"><a
                                                                                                class="dropdown-item neweditpan"
                                                                                                onclick="removepack('5333');"><i
                                                                                                    class="fa fa-trash-o"
                                                                                                    aria-hidden="true"></i></a>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>

                                                                                <tr>
                                                                                    <td>
                                                                                        <a href="display.html?ga=itineraries&amp;view=1&amp;id=105333"
                                                                                            target="_blank">
                                                                                            <table border="0"
                                                                                                cellpadding="0"
                                                                                                cellspacing="0"
                                                                                                class="addbynewbadges">
                                                                                                <tbody>
                                                                                                    <tr>
                                                                                                        <td colspan="2"
                                                                                                            style="padding-right:10px !important;">
                                                                                                            <img src="http://localhost:8081/project/I2ACrm/staging/package_image/bali1704356336.png"
                                                                                                                width="64"
                                                                                                                height="46">
                                                                                                        </td>
                                                                                                        <td> Bali 5N/6D
                                                                                                            - Without
                                                                                                            Hotel Bali
                                                                                                            5N/6D -
                                                                                                            Without
                                                                                                            Hotel <div
                                                                                                                style="color:#999999; font-size:10px; margin-top:2px;">
                                                                                                                ID:
                                                                                                                105333 -
                                                                                                                Bali
                                                                                                                &nbsp;|&nbsp;
                                                                                                                8
                                                                                                                Adult(s)
                                                                                                                - 0
                                                                                                                Child(s)
                                                                                                            </div>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </a>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div align="center">6 Days
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>125,800 </td>
                                                                                    <td width="15%">
                                                                                        <table border="0"
                                                                                            cellpadding="0"
                                                                                            cellspacing="0"
                                                                                            class="addbynewbadges">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <td colspan="2">
                                                                                                        <div
                                                                                                            class="listnameicon">
                                                                                                            S</div>
                                                                                                    </td>
                                                                                                    <td>Suchita</td>
                                                                                                </tr>

                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                    <td width="1%">
                                                                                        <div align="center"><a
                                                                                                class="dropdown-item neweditpan"
                                                                                                onclick="removepack('5333');"><i
                                                                                                    class="fa fa-trash-o"
                                                                                                    aria-hidden="true"></i></a>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                                <script>
                                                                                    function removepack(id) {
                                                                                        var removeval = id + ',';

                                                                                        var selectedpackageslist = $('#selectedpackageslist').val();

                                                                                        selectedpackageslist = selectedpackageslist.replace(removeval, '');

                                                                                        $('#selectedpackageslist').val(selectedpackageslist);

                                                                                        load_packages_landingpage();
                                                                                    }
                                                                                </script>

                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>

                                                                <script>
                                                                    function load_packages_landingpage() {
                                                                        var selectedpackageslist = $('#selectedpackageslist').val();
                                                                        $('#load_packages_landingpage').load('load_packages_landingpage.php?id=' + selectedpackageslist);
                                                                    }
                                                                    load_packages_landingpage();
                                                                </script>

                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Lead Source</label>

                                                                <select id="leadSource" name="leadSource"
                                                                    class="form-control" autocomplete="off">
                                                                    <option value="16" selected="selected">
                                                                        Advertisment</option>
                                                                    <option value="44">Agent</option>
                                                                    <option value="45">AkbarTravel</option>
                                                                    <option value="11">Chat</option>
                                                                    <option value="13">Facebook</option>
                                                                    <option value="46">Flamingo Travels</option>
                                                                    <option value="47">Google</option>
                                                                    <option value="12">Hello Travel</option>
                                                                    <option value="14">Instagram</option>
                                                                    <option value="9">Ixigo</option>
                                                                    <option value="6">Justdial</option>
                                                                    <option value="15">Online</option>
                                                                    <option value="10">Others</option>
                                                                    <option value="19">PPC</option>
                                                                    <option value="17">Referral</option>
                                                                    <option value="3">Telephone</option>
                                                                    <option value="49">Test Lead</option>
                                                                    <option value="7">Travel Triangle</option>
                                                                    <option value="48">TripClap</option>
                                                                    <option value="50">TripCrafters</option>
                                                                    <option value="1">Walk-In</option>
                                                                    <option value="2">Website</option>
                                                                    <option value="18">WhatsApp</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Facebook</label>
                                                                <input type="text" class="form-control"
                                                                    id="facebook" name="facebook" value="">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Instagram</label>
                                                                <input type="text" class="form-control"
                                                                    id="instagram" name="instagram" value="">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Twitter</label>
                                                                <input type="text" class="form-control"
                                                                    id="twitter" name="twitter" value="">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Youtube</label>
                                                                <input type="text" class="form-control"
                                                                    id="youtube" name="youtube" value="">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Pinterest</label>
                                                                <input type="text" class="form-control"
                                                                    id="pinterest" name="pinterest" value="">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Meta Title</label>
                                                                <input type="text" class="form-control"
                                                                    id="metaTitle" name="metaTitle" value="">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Meta
                                                                    Description</label>
                                                                <input type="text" class="form-control"
                                                                    id="metaDescription" name="metaDescription"
                                                                    value="">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Meta Keyword</label>
                                                                <input type="text" class="form-control"
                                                                    id="metaKeyword" name="metaKeyword"
                                                                    value="">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Header Script</label>
                                                                <textarea name="headerScript" rows="3" class="form-control" id="headerScript"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Footer Script</label>
                                                                <textarea name="footerScript" rows="3" class="form-control" id="footerScript"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <label for="validationCustom02">Staus</label>
                                                                <select name="status" id="paymentStatus"
                                                                    class="form-control">
                                                                    <option value="1" selected="selected">Active
                                                                    </option>
                                                                    <option value="0">In-Active</option>

                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-12">

                                                    <div class="form-group mb-0" style="padding: 20px 10px;  border-top: 1px solid #e6e6e6; overflow:hidden; margin-top:20px;">
                                                        <button type="submit" id="savingbutton"
                                                            class="btn btn-secondary"
                                                            onclick="this.form.submit(); this.disabled=true; this.value='Saving...';"
                                                            style="float:right;">
                                                            Save Landing Page
                                                        </button>
                                                        <input autocomplete="false" name="action" type="hidden"
                                                            id="action" value="addemailtemplate">
                                                        <input autocomplete="false" name="editid" type="hidden"
                                                            id="editid" value="100001">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
