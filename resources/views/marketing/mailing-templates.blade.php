@extends('layouts.app')
@section('content')
</div>
<div class=" ">
    <div class="col-md-12 col-xl-12" style="padding-top:32px;">
        <div class="card">
            <div class="card-body" style="padding:0px;">
                <form action="frmaction.html" method="post" enctype="multipart/form-data" name="addeditfrm"
                    target="actoinfrm" id="addeditfrm">
                    <div id="bulkassign" style="display:none;padding: 5px 2px; background-color: #f0f0f0; border-bottom: 2px solid #ddd; border-radius: 3px; margin-bottom: 10px; width:100%; float:left;">
                        <table border="0" cellspacing="0" cellpadding="5">
                            <tbody>
                                <tr>
                                    <td style="font-size:13px;">
                                        <input type="checkbox" id="ckbCheckAll" style="width: 16px; height: 16px;margin-left: 6px;"></td>
                                    <td style="font-size:13px;">Select All&nbsp;</td>
                                    <td>
                                        <button type="submit" id="savingbutton" class="btn btn-primary btn-primaryred" onclick="this.form.submit(); this.value='Saving...';" style="float:right;padding: 3px 10px;">
                                            Delete Selected Template
                                        </button>
                                    </td>
                                    <td>
                                        <input autocomplete="false" name="action" type="hidden" id="action" value="bulktemplatedelete">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="1%">&nbsp;</th>
                                <th><strong>ID</strong></th>
                                <th><strong>Name</strong></th>
                                <th>Mail Subject </th>
                                <th width="15%" align="left">By</th>
                                <th width="12%">Date</th>
                                <th width="1%">&nbsp; </th>
                                <th width="1%">&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td width="1%">
                                    <input type="checkbox" name="assignall[]" class="checkBoxClass"id="assignqury" value="100001" onclick="selectedfun();" style="width: 16px; height: 16px;"></td>
                                <td>
                                    <a style="cursor:pointer;" onclick="openPopup('View Template',this,'1200px')" data-toggle="modal" data-target=".bs-example-modal-center" popaction="action=viewtemplate&amp;id=100001"><strong>100001</strong></a>
                                </td>
                                <td>
                                    <a style="cursor:pointer;" onclick="openPopup('View Template',this,'1200px')" data-toggle="modal" data-target=".bs-example-modal-center"popaction="action=viewtemplate&amp;id=100001"><strong>test</strong></a></td>
                                <td>test</td>
                                <td width="15%">
                                    <table border="0" cellpadding="0" cellspacing="0" class="addbynewbadges">
                                        <tbody>
                                            <tr>
                                                <td colspan="2">
                                                    <div class="listnameicon">i</div>
                                                </td>
                                                <td>i2a</td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </td>
                                <td width="12%">09-02-2026</td>
                                <td width="1%">
                                    <a class="dropdown-item neweditpan" onclick="openPopup('View Template',this,'1200px')" data-toggle="modal" data-target=".bs-example-modal-center" popaction="action=viewtemplate&amp;id=100001" style="float:left;">
                                        <i class="fa fa-eye" aria-hidden="true"></i></a>
                                    </td>
                                <td width="1%">
                                    <a class="dropdown-item neweditpan" href="display.html?ga=mailing-templates&amp;add=1&amp;id=100001"><i class="fa fa-pencil" aria-hidden="true"></i></a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </form>
                <div class="mt-3 pageingouter">
                    <div style="float: left; font-size: 13px; padding: 7px 11px; border: 1px solid #ededed; background-color: #fff; color: #000;">
                        Total Records: <strong>1</strong></div>
                    <div class="pagingnumbers"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
