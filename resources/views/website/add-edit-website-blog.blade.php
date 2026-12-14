<div class="main-content">
    <div class="page-content">
        <div class=" ">
            <div class="col-md-12 col-xl-12">
                <div class="card" style="min-height:500px;">
                    <div class="card-body">
                        <h4 class="card-title" style=" margin-top:0px; overflow:hidden;">Edit Blog Post<div class="float-right">
                                <a href="display.html?ga=website-blog">
                                    <button type="button" class="btn btn-primary btn-lg waves-effect waves-light" style="margin-bottom:10px;">Back</button>
                                </a>
                            </div>
                        </h4>
                        <div class=" ">
                            <form action="frmaction.html" method="post" enctype="multipart/form-data" name="addeditfrm"
                                target="actoinfrm" id="addeditfrm">
                                <div class=" ">
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="row" style="padding: 5px; margin: 5px; border: 1px solid #ddd; padding-top: 12px; border-radius: 4px;">
                                                    <div class="col-lg-8">
                                                        <div class="form-group">
                                                            <label for="validationCustom02">Title <span style="color:#FF0000;">*</span></label>
                                                            <input type="text" class="form-control redborder" id="name" name="name" value="man">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="form-group">
                                                            <label for="validationCustom02">Status <span  style="color:#FF0000;">*</span></label>
                                                            <select name="status" id="ff" class="form-control">
                                                                <option value="1">Active</option>
                                                                <option value="0" selected="selected">Inactive
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label for="validationCustom02">Photo
                                                            </label>
                                                            <input name="image" type="file" id="changeprofilepic"  class="form-control">
                                                            <input name="oldlogo" type="hidden" id="oldlogo" value="">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label for="validationCustom02">Description</label>
                                                            <textarea name="description" class="editorclass" id="description" style="height: 350px; visibility: hidden; display: none;">&lt;p&gt;&lt;iframe allowfullscreen="" frameborder="0" height="360" src="//www.youtube.com/embed/v-_b6E1QWtg" width="640"&gt;&lt;/iframe&gt;&lt;/p&gt;
                                                            </textarea>
                                                            <div id="cke_description"
                                                                class="cke_1 cke cke_reset cke_chrome cke_editor_description cke_ltr cke_browser_webkit"
                                                                dir="ltr" lang="en" role="application"
                                                                aria-labelledby="cke_description_arialbl"><span
                                                                    id="cke_description_arialbl"
                                                                    class="cke_voice_label">Rich Text Editor,
                                                                    description</span>
                                                                <div class="cke_inner cke_reset" role="presentation">
                                                                    <span id="cke_1_top" class="cke_top cke_reset_all"
                                                                        role="presentation"
                                                                        style="height: auto; user-select: none;"><span
                                                                            id="cke_7"
                                                                            class="cke_voice_label">Editor
                                                                            toolbars</span><span id="cke_1_toolbox"
                                                                            class="cke_toolbox" role="group"
                                                                            aria-labelledby="cke_7"
                                                                            onmousedown="return false;"><span
                                                                                id="cke_12" class="cke_toolbar"
                                                                                aria-labelledby="cke_12_label"
                                                                                role="toolbar"><span id="cke_12_label"
                                                                                    class="cke_voice_label">Document</span><span
                                                                                    class="cke_toolbar_start"></span><span
                                                                                    class="cke_toolgroup"
                                                                                    role="presentation"><a
                                                                                        id="cke_13"
                                                                                        class="cke_button cke_button__source  cke_button_off" "="" href="javascript:void('Source')" title="Source" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_13_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(2,event);" onfocus="return CKEDITOR.tools.callFunction(3,event);" onmousedown="return CKEDITOR.tools.callFunction(4,event);" onclick="CKEDITOR.tools.callFunction(5,this);return false;"><span class="cke_button_icon cke_button__source_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1800px;background-size:auto;">&nbsp;</span><span id="cke_13_label" class="cke_button_label cke_button__source_label" aria-hidden="false">Source</span></a><span class="cke_toolbar_separator" role="separator"></span><a id="cke_14" class="cke_button cke_button__save  cke_button_off" "=""
                                                                                        href="javascript:void('Save')"
                                                                                        title="Save" tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_14_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(6,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(7,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(8,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(9,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__save_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1680px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_14_label"
                                                                                            class="cke_button_label cke_button__save_label"
                                                                                            aria-hidden="false">Save</span></a><a
                                                                                        id="cke_15"
                                                                                        class="cke_button cke_button__newpage  cke_button_off" "="" href="javascript:void('New Page')" title="New Page" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_15_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(10,event);" onfocus="return CKEDITOR.tools.callFunction(11,event);" onmousedown="return CKEDITOR.tools.callFunction(12,event);" onclick="CKEDITOR.tools.callFunction(13,this);return false;"><span class="cke_button_icon cke_button__newpage_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1416px;background-size:auto;">&nbsp;</span><span id="cke_15_label" class="cke_button_label cke_button__newpage_label" aria-hidden="false">New Page</span></a><a id="cke_16" class="cke_button cke_button__preview  cke_button_off" "=""
                                                                                        href="javascript:void('Preview')"
                                                                                        title="Preview" tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_16_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(14,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(15,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(16,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(17,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__preview_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1608px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_16_label"
                                                                                            class="cke_button_label cke_button__preview_label"
                                                                                            aria-hidden="false">Preview</span></a><a
                                                                                        id="cke_17"
                                                                                        class="cke_button cke_button__print  cke_button_off" "="" href="javascript:void('Print')" title="Print" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_17_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(18,event);" onfocus="return CKEDITOR.tools.callFunction(19,event);" onmousedown="return CKEDITOR.tools.callFunction(20,event);" onclick="CKEDITOR.tools.callFunction(21,this);return false;"><span class="cke_button_icon cke_button__print_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1632px;background-size:auto;">&nbsp;</span><span id="cke_17_label" class="cke_button_label cke_button__print_label" aria-hidden="false">Print</span></a><span class="cke_toolbar_separator" role="separator"></span><a id="cke_18" class="cke_button cke_button__templates  cke_button_off" "=""
                                                                                        href="javascript:void('Templates')"
                                                                                        title="Templates"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_18_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(22,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(23,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(24,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(25,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__templates_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -456px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_18_label"
                                                                                            class="cke_button_label cke_button__templates_label"
                                                                                            aria-hidden="false">Templates</span></a></span><span
                                                                                    class="cke_toolbar_end"></span></span><span
                                                                                id="cke_19" class="cke_toolbar"
                                                                                aria-labelledby="cke_19_label"
                                                                                role="toolbar"><span id="cke_19_label"
                                                                                    class="cke_voice_label">Clipboard/Undo</span><span
                                                                                    class="cke_toolbar_start"></span><span
                                                                                    class="cke_toolgroup"
                                                                                    role="presentation"><a
                                                                                        id="cke_20"
                                                                                        class="cke_button cke_button__cut cke_button_disabled " "="" href="javascript:void('Cut')" title="Cut" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_20_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(26,event);" onfocus="return CKEDITOR.tools.callFunction(27,event);" onmousedown="return CKEDITOR.tools.callFunction(28,event);" onclick="CKEDITOR.tools.callFunction(29,this);return false;"><span class="cke_button_icon cke_button__cut_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -312px;background-size:auto;">&nbsp;</span><span id="cke_20_label" class="cke_button_label cke_button__cut_label" aria-hidden="false">Cut</span></a><a id="cke_21" class="cke_button cke_button__copy cke_button_disabled " "=""
                                                                                        href="javascript:void('Copy')"
                                                                                        title="Copy" tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_21_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(30,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(31,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(32,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(33,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__copy_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -264px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_21_label"
                                                                                            class="cke_button_label cke_button__copy_label"
                                                                                            aria-hidden="false">Copy</span></a><a
                                                                                        id="cke_22"
                                                                                        class="cke_button cke_button__paste  cke_button_off" "="" href="javascript:void('Paste')" title="Paste" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_22_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(34,event);" onfocus="return CKEDITOR.tools.callFunction(35,event);" onmousedown="return CKEDITOR.tools.callFunction(36,event);" onclick="CKEDITOR.tools.callFunction(37,this);return false;"><span class="cke_button_icon cke_button__paste_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -360px;background-size:auto;">&nbsp;</span><span id="cke_22_label" class="cke_button_label cke_button__paste_label" aria-hidden="false">Paste</span></a><a id="cke_23" class="cke_button cke_button__pastetext  cke_button_off" "=""
                                                                                        href="javascript:void('Paste as plain text')"
                                                                                        title="Paste as plain text"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_23_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(38,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(39,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(40,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(41,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__pastetext_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1512px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_23_label"
                                                                                            class="cke_button_label cke_button__pastetext_label"
                                                                                            aria-hidden="false">Paste
                                                                                            as plain text</span></a><a
                                                                                        id="cke_24"
                                                                                        class="cke_button cke_button__pastefromword  cke_button_off" "="" href="javascript:void('Paste from Word')" title="Paste from Word" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_24_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(42,event);" onfocus="return CKEDITOR.tools.callFunction(43,event);" onmousedown="return CKEDITOR.tools.callFunction(44,event);" onclick="CKEDITOR.tools.callFunction(45,this);return false;"><span class="cke_button_icon cke_button__pastefromword_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1560px;background-size:auto;">&nbsp;</span><span id="cke_24_label" class="cke_button_label cke_button__pastefromword_label" aria-hidden="false">Paste from Word</span></a><span class="cke_toolbar_separator" role="separator"></span><a id="cke_25" class="cke_button cke_button__undo cke_button_disabled" "=""
                                                                                        href="javascript:void('Undo')"
                                                                                        title="Undo" tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_25_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(46,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(47,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(48,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(49,this);return false;"
                                                                                        aria-disabled="true"><span
                                                                                            class="cke_button_icon cke_button__undo_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1968px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_25_label"
                                                                                            class="cke_button_label cke_button__undo_label"
                                                                                            aria-hidden="false">Undo</span></a><a
                                                                                        id="cke_26"
                                                                                        class="cke_button cke_button__redo cke_button_disabled" "="" href="javascript:void('Redo')" title="Redo" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_26_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(50,event);" onfocus="return CKEDITOR.tools.callFunction(51,event);" onmousedown="return CKEDITOR.tools.callFunction(52,event);" onclick="CKEDITOR.tools.callFunction(53,this);return false;" aria-disabled="true"><span class="cke_button_icon cke_button__redo_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1920px;background-size:auto;">&nbsp;</span><span id="cke_26_label" class="cke_button_label cke_button__redo_label" aria-hidden="false">Redo</span></a></span><span class="cke_toolbar_end"></span></span><span id="cke_27" class="cke_toolbar" aria-labelledby="cke_27_label" role="toolbar"><span id="cke_27_label" class="cke_voice_label">Editing</span><span class="cke_toolbar_start"></span><span class="cke_toolgroup" role="presentation"><a id="cke_28" class="cke_button cke_button__find  cke_button_off" "=""
                                                                                        href="javascript:void('Find')"
                                                                                        title="Find" tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_28_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(54,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(55,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(56,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(57,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__find_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -528px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_28_label"
                                                                                            class="cke_button_label cke_button__find_label"
                                                                                            aria-hidden="false">Find</span></a><a
                                                                                        id="cke_29"
                                                                                        class="cke_button cke_button__replace  cke_button_off" "="" href="javascript:void('Replace')" title="Replace" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_29_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(58,event);" onfocus="return CKEDITOR.tools.callFunction(59,event);" onmousedown="return CKEDITOR.tools.callFunction(60,event);" onclick="CKEDITOR.tools.callFunction(61,this);return false;"><span class="cke_button_icon cke_button__replace_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -552px;background-size:auto;">&nbsp;</span><span id="cke_29_label" class="cke_button_label cke_button__replace_label" aria-hidden="false">Replace</span></a><span class="cke_toolbar_separator" role="separator"></span><a id="cke_30" class="cke_button cke_button__selectall  cke_button_off" "=""
                                                                                        href="javascript:void('Select All')"
                                                                                        title="Select All"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_30_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(62,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(63,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(64,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(65,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__selectall_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1704px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_30_label"
                                                                                            class="cke_button_label cke_button__selectall_label"
                                                                                            aria-hidden="false">Select
                                                                                            All</span></a><span
                                                                                        class="cke_toolbar_separator"
                                                                                        role="separator"></span><a
                                                                                        id="cke_31"
                                                                                        class="cke_button cke_button__scayt cke_button_off " "="" href="javascript:void('Spell Check As You Type')" title="Spell Check As You Type" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_31_label" aria-haspopup="true" onkeydown="return CKEDITOR.tools.callFunction(66,event);" onfocus="return CKEDITOR.tools.callFunction(67,event);" onmousedown="return CKEDITOR.tools.callFunction(68,event);" onclick="CKEDITOR.tools.callFunction(69,this);return false;"><span class="cke_button_icon cke_button__scayt_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1848px;background-size:auto;">&nbsp;</span><span id="cke_31_label" class="cke_button_label cke_button__scayt_label" aria-hidden="false">Spell Check As You Type</span><span class="cke_button_arrow"></span></a></span><span class="cke_toolbar_end"></span></span><span id="cke_32" class="cke_toolbar" aria-labelledby="cke_32_label" role="toolbar"><span id="cke_32_label" class="cke_voice_label">Forms</span><span class="cke_toolbar_start"></span><span class="cke_toolgroup" role="presentation"><a id="cke_33" class="cke_button cke_button__form  cke_button_off" "=""
                                                                                        href="javascript:void('Form')"
                                                                                        title="Form" tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_33_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(70,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(71,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(72,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(73,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__form_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -648px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_33_label"
                                                                                            class="cke_button_label cke_button__form_label"
                                                                                            aria-hidden="false">Form</span></a><a
                                                                                        id="cke_34"
                                                                                        class="cke_button cke_button__checkbox  cke_button_off" "="" href="javascript:void('Checkbox')" title="Checkbox" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_34_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(74,event);" onfocus="return CKEDITOR.tools.callFunction(75,event);" onmousedown="return CKEDITOR.tools.callFunction(76,event);" onclick="CKEDITOR.tools.callFunction(77,this);return false;"><span class="cke_button_icon cke_button__checkbox_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -624px;background-size:auto;">&nbsp;</span><span id="cke_34_label" class="cke_button_label cke_button__checkbox_label" aria-hidden="false">Checkbox</span></a><a id="cke_35" class="cke_button cke_button__radio  cke_button_off" "=""
                                                                                        href="javascript:void('Radio Button')"
                                                                                        title="Radio Button"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_35_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(78,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(79,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(80,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(81,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__radio_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -720px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_35_label"
                                                                                            class="cke_button_label cke_button__radio_label"
                                                                                            aria-hidden="false">Radio
                                                                                            Button</span></a><a
                                                                                        id="cke_36"
                                                                                        class="cke_button cke_button__textfield  cke_button_off" "="" href="javascript:void('Text Field')" title="Text Field" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_36_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(82,event);" onfocus="return CKEDITOR.tools.callFunction(83,event);" onmousedown="return CKEDITOR.tools.callFunction(84,event);" onclick="CKEDITOR.tools.callFunction(85,this);return false;"><span class="cke_button_icon cke_button__textfield_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -864px;background-size:auto;">&nbsp;</span><span id="cke_36_label" class="cke_button_label cke_button__textfield_label" aria-hidden="false">Text Field</span></a><a id="cke_37" class="cke_button cke_button__textarea  cke_button_off" "=""
                                                                                        href="javascript:void('Textarea')"
                                                                                        title="Textarea"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_37_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(86,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(87,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(88,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(89,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__textarea_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -816px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_37_label"
                                                                                            class="cke_button_label cke_button__textarea_label"
                                                                                            aria-hidden="false">Textarea</span></a><a
                                                                                        id="cke_38"
                                                                                        class="cke_button cke_button__select  cke_button_off" "="" href="javascript:void('Selection Field')" title="Selection Field" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_38_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(90,event);" onfocus="return CKEDITOR.tools.callFunction(91,event);" onmousedown="return CKEDITOR.tools.callFunction(92,event);" onclick="CKEDITOR.tools.callFunction(93,this);return false;"><span class="cke_button_icon cke_button__select_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -768px;background-size:auto;">&nbsp;</span><span id="cke_38_label" class="cke_button_label cke_button__select_label" aria-hidden="false">Selection Field</span></a><a id="cke_39" class="cke_button cke_button__button  cke_button_off" "=""
                                                                                        href="javascript:void('Button')"
                                                                                        title="Button" tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_39_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(94,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(95,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(96,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(97,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__button_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -600px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_39_label"
                                                                                            class="cke_button_label cke_button__button_label"
                                                                                            aria-hidden="false">Button</span></a><a
                                                                                        id="cke_40"
                                                                                        class="cke_button cke_button__imagebutton  cke_button_off" "="" href="javascript:void('Image Button')" title="Image Button" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_40_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(98,event);" onfocus="return CKEDITOR.tools.callFunction(99,event);" onmousedown="return CKEDITOR.tools.callFunction(100,event);" onclick="CKEDITOR.tools.callFunction(101,this);return false;"><span class="cke_button_icon cke_button__imagebutton_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -696px;background-size:auto;">&nbsp;</span><span id="cke_40_label" class="cke_button_label cke_button__imagebutton_label" aria-hidden="false">Image Button</span></a><a id="cke_41" class="cke_button cke_button__hiddenfield  cke_button_off" "=""
                                                                                        href="javascript:void('Hidden Field')"
                                                                                        title="Hidden Field"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_41_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(102,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(103,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(104,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(105,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__hiddenfield_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -672px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_41_label"
                                                                                            class="cke_button_label cke_button__hiddenfield_label"
                                                                                            aria-hidden="false">Hidden
                                                                                            Field</span></a></span><span
                                                                                    class="cke_toolbar_end"></span></span><span
                                                                                class="cke_toolbar_break"></span><span
                                                                                id="cke_42" class="cke_toolbar"
                                                                                aria-labelledby="cke_42_label"
                                                                                role="toolbar"><span id="cke_42_label"
                                                                                    class="cke_voice_label">Basic
                                                                                    Styles</span><span
                                                                                    class="cke_toolbar_start"></span><span
                                                                                    class="cke_toolgroup"
                                                                                    role="presentation"><a
                                                                                        id="cke_43"
                                                                                        class="cke_button cke_button__bold  cke_button_off" "="" href="javascript:void('Bold')" title="Bold" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_43_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(106,event);" onfocus="return CKEDITOR.tools.callFunction(107,event);" onmousedown="return CKEDITOR.tools.callFunction(108,event);" onclick="CKEDITOR.tools.callFunction(109,this);return false;"><span class="cke_button_icon cke_button__bold_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -24px;background-size:auto;">&nbsp;</span><span id="cke_43_label" class="cke_button_label cke_button__bold_label" aria-hidden="false">Bold</span></a><a id="cke_44" class="cke_button cke_button__italic  cke_button_off" "=""
                                                                                        href="javascript:void('Italic')"
                                                                                        title="Italic" tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_44_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(110,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(111,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(112,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(113,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__italic_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -48px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_44_label"
                                                                                            class="cke_button_label cke_button__italic_label"
                                                                                            aria-hidden="false">Italic</span></a><a
                                                                                        id="cke_45"
                                                                                        class="cke_button cke_button__underline  cke_button_off" "="" href="javascript:void('Underline')" title="Underline" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_45_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(114,event);" onfocus="return CKEDITOR.tools.callFunction(115,event);" onmousedown="return CKEDITOR.tools.callFunction(116,event);" onclick="CKEDITOR.tools.callFunction(117,this);return false;"><span class="cke_button_icon cke_button__underline_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -144px;background-size:auto;">&nbsp;</span><span id="cke_45_label" class="cke_button_label cke_button__underline_label" aria-hidden="false">Underline</span></a><a id="cke_46" class="cke_button cke_button__strike  cke_button_off" "=""
                                                                                        href="javascript:void('Strike Through')"
                                                                                        title="Strike Through"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_46_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(118,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(119,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(120,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(121,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__strike_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -72px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_46_label"
                                                                                            class="cke_button_label cke_button__strike_label"
                                                                                            aria-hidden="false">Strike
                                                                                            Through</span></a><a
                                                                                        id="cke_47"
                                                                                        class="cke_button cke_button__subscript  cke_button_off" "="" href="javascript:void('Subscript')" title="Subscript" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_47_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(122,event);" onfocus="return CKEDITOR.tools.callFunction(123,event);" onmousedown="return CKEDITOR.tools.callFunction(124,event);" onclick="CKEDITOR.tools.callFunction(125,this);return false;"><span class="cke_button_icon cke_button__subscript_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -96px;background-size:auto;">&nbsp;</span><span id="cke_47_label" class="cke_button_label cke_button__subscript_label" aria-hidden="false">Subscript</span></a><a id="cke_48" class="cke_button cke_button__superscript  cke_button_off" "=""
                                                                                        href="javascript:void('Superscript')"
                                                                                        title="Superscript"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_48_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(126,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(127,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(128,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(129,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__superscript_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -120px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_48_label"
                                                                                            class="cke_button_label cke_button__superscript_label"
                                                                                            aria-hidden="false">Superscript</span></a><span
                                                                                        class="cke_toolbar_separator"
                                                                                        role="separator"></span><a
                                                                                        id="cke_49"
                                                                                        class="cke_button cke_button__removeformat  cke_button_off" "="" href="javascript:void('Remove Format')" title="Remove Format" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_49_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(130,event);" onfocus="return CKEDITOR.tools.callFunction(131,event);" onmousedown="return CKEDITOR.tools.callFunction(132,event);" onclick="CKEDITOR.tools.callFunction(133,this);return false;"><span class="cke_button_icon cke_button__removeformat_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1656px;background-size:auto;">&nbsp;</span><span id="cke_49_label" class="cke_button_label cke_button__removeformat_label" aria-hidden="false">Remove Format</span></a></span><span class="cke_toolbar_end"></span></span><span id="cke_50" class="cke_toolbar" aria-labelledby="cke_50_label" role="toolbar"><span id="cke_50_label" class="cke_voice_label">Paragraph</span><span class="cke_toolbar_start"></span><span class="cke_toolgroup" role="presentation"><a id="cke_51" class="cke_button cke_button__numberedlist  cke_button_off" "=""
                                                                                        href="javascript:void('Insert/Remove Numbered List')"
                                                                                        title="Insert/Remove Numbered List"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_51_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(134,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(135,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(136,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(137,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__numberedlist_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1344px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_51_label"
                                                                                            class="cke_button_label cke_button__numberedlist_label"
                                                                                            aria-hidden="false">Insert/Remove
                                                                                            Numbered List</span></a><a
                                                                                        id="cke_52"
                                                                                        class="cke_button cke_button__bulletedlist  cke_button_off" "="" href="javascript:void('Insert/Remove Bulleted List')" title="Insert/Remove Bulleted List" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_52_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(138,event);" onfocus="return CKEDITOR.tools.callFunction(139,event);" onmousedown="return CKEDITOR.tools.callFunction(140,event);" onclick="CKEDITOR.tools.callFunction(141,this);return false;"><span class="cke_button_icon cke_button__bulletedlist_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1296px;background-size:auto;">&nbsp;</span><span id="cke_52_label" class="cke_button_label cke_button__bulletedlist_label" aria-hidden="false">Insert/Remove Bulleted List</span></a><span class="cke_toolbar_separator" role="separator"></span><a id="cke_53" class="cke_button cke_button__outdent cke_button_disabled" "=""
                                                                                        href="javascript:void('Decrease Indent')"
                                                                                        title="Decrease Indent"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_53_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(142,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(143,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(144,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(145,this);return false;"
                                                                                        aria-disabled="true"><span
                                                                                            class="cke_button_icon cke_button__outdent_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1032px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_53_label"
                                                                                            class="cke_button_label cke_button__outdent_label"
                                                                                            aria-hidden="false">Decrease
                                                                                            Indent</span></a><a
                                                                                        id="cke_54"
                                                                                        class="cke_button cke_button__indent  cke_button_off" "="" href="javascript:void('Increase Indent')" title="Increase Indent" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_54_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(146,event);" onfocus="return CKEDITOR.tools.callFunction(147,event);" onmousedown="return CKEDITOR.tools.callFunction(148,event);" onclick="CKEDITOR.tools.callFunction(149,this);return false;"><span class="cke_button_icon cke_button__indent_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -984px;background-size:auto;">&nbsp;</span><span id="cke_54_label" class="cke_button_label cke_button__indent_label" aria-hidden="false">Increase Indent</span></a><span class="cke_toolbar_separator" role="separator"></span><a id="cke_55" class="cke_button cke_button__blockquote  cke_button_off" "=""
                                                                                        href="javascript:void('Block Quote')"
                                                                                        title="Block Quote"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_55_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(150,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(151,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(152,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(153,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__blockquote_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -216px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_55_label"
                                                                                            class="cke_button_label cke_button__blockquote_label"
                                                                                            aria-hidden="false">Block
                                                                                            Quote</span></a><a
                                                                                        id="cke_56"
                                                                                        class="cke_button cke_button__creatediv  cke_button_off" "="" href="javascript:void('Create Div Container')" title="Create Div Container" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_56_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(154,event);" onfocus="return CKEDITOR.tools.callFunction(155,event);" onmousedown="return CKEDITOR.tools.callFunction(156,event);" onclick="CKEDITOR.tools.callFunction(157,this);return false;"><span class="cke_button_icon cke_button__creatediv_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -480px;background-size:auto;">&nbsp;</span><span id="cke_56_label" class="cke_button_label cke_button__creatediv_label" aria-hidden="false">Create Div Container</span></a><span class="cke_toolbar_separator" role="separator"></span><a id="cke_57" class="cke_button cke_button__justifyleft cke_button_on" "=""
                                                                                        href="javascript:void('Align Left')"
                                                                                        title="Align Left"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_57_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(158,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(159,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(160,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(161,this);return false;"
                                                                                        aria-pressed="true"><span
                                                                                            class="cke_button_icon cke_button__justifyleft_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1128px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_57_label"
                                                                                            class="cke_button_label cke_button__justifyleft_label"
                                                                                            aria-hidden="false">Align
                                                                                            Left</span></a><a
                                                                                        id="cke_58"
                                                                                        class="cke_button cke_button__justifycenter  cke_button_off" "="" href="javascript:void('Center')" title="Center" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_58_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(162,event);" onfocus="return CKEDITOR.tools.callFunction(163,event);" onmousedown="return CKEDITOR.tools.callFunction(164,event);" onclick="CKEDITOR.tools.callFunction(165,this);return false;"><span class="cke_button_icon cke_button__justifycenter_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1104px;background-size:auto;">&nbsp;</span><span id="cke_58_label" class="cke_button_label cke_button__justifycenter_label" aria-hidden="false">Center</span></a><a id="cke_59" class="cke_button cke_button__justifyright  cke_button_off" "=""
                                                                                        href="javascript:void('Align Right')"
                                                                                        title="Align Right"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_59_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(166,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(167,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(168,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(169,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__justifyright_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1152px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_59_label"
                                                                                            class="cke_button_label cke_button__justifyright_label"
                                                                                            aria-hidden="false">Align
                                                                                            Right</span></a><a
                                                                                        id="cke_60"
                                                                                        class="cke_button cke_button__justifyblock  cke_button_off" "="" href="javascript:void('Justify')" title="Justify" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_60_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(170,event);" onfocus="return CKEDITOR.tools.callFunction(171,event);" onmousedown="return CKEDITOR.tools.callFunction(172,event);" onclick="CKEDITOR.tools.callFunction(173,this);return false;"><span class="cke_button_icon cke_button__justifyblock_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1080px;background-size:auto;">&nbsp;</span><span id="cke_60_label" class="cke_button_label cke_button__justifyblock_label" aria-hidden="false">Justify</span></a><span class="cke_toolbar_separator" role="separator"></span><a id="cke_61" class="cke_button cke_button__bidiltr cke_button_on" "=""
                                                                                        href="javascript:void('Text direction from left to right')"
                                                                                        title="Text direction from left to right"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_61_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(174,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(175,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(176,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(177,this);return false;"
                                                                                        aria-pressed="true"><span
                                                                                            class="cke_button_icon cke_button__bidiltr_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -168px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_61_label"
                                                                                            class="cke_button_label cke_button__bidiltr_label"
                                                                                            aria-hidden="false">Text
                                                                                            direction from left to
                                                                                            right</span></a><a
                                                                                        id="cke_62"
                                                                                        class="cke_button cke_button__bidirtl  cke_button_off" "="" href="javascript:void('Text direction from right to left')" title="Text direction from right to left" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_62_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(178,event);" onfocus="return CKEDITOR.tools.callFunction(179,event);" onmousedown="return CKEDITOR.tools.callFunction(180,event);" onclick="CKEDITOR.tools.callFunction(181,this);return false;"><span class="cke_button_icon cke_button__bidirtl_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -192px;background-size:auto;">&nbsp;</span><span id="cke_62_label" class="cke_button_label cke_button__bidirtl_label" aria-hidden="false">Text direction from right to left</span></a></span><span class="cke_toolbar_end"></span></span><span id="cke_63" class="cke_toolbar" aria-labelledby="cke_63_label" role="toolbar"><span id="cke_63_label" class="cke_voice_label">Links</span><span class="cke_toolbar_start"></span><span class="cke_toolgroup" role="presentation"><a id="cke_64" class="cke_button cke_button__link  cke_button_off" "=""
                                                                                        href="javascript:void('Link')"
                                                                                        title="Link" tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_64_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(182,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(183,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(184,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(185,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__link_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1224px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_64_label"
                                                                                            class="cke_button_label cke_button__link_label"
                                                                                            aria-hidden="false">Link</span></a><a
                                                                                        id="cke_65"
                                                                                        class="cke_button cke_button__unlink cke_button_disabled" "="" href="javascript:void('Unlink')" title="Unlink" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_65_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(186,event);" onfocus="return CKEDITOR.tools.callFunction(187,event);" onmousedown="return CKEDITOR.tools.callFunction(188,event);" onclick="CKEDITOR.tools.callFunction(189,this);return false;" aria-disabled="true"><span class="cke_button_icon cke_button__unlink_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1248px;background-size:auto;">&nbsp;</span><span id="cke_65_label" class="cke_button_label cke_button__unlink_label" aria-hidden="false">Unlink</span></a><a id="cke_66" class="cke_button cke_button__anchor  cke_button_off" "=""
                                                                                        href="javascript:void('Anchor')"
                                                                                        title="Anchor"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_66_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(190,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(191,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(192,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(193,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__anchor_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1200px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_66_label"
                                                                                            class="cke_button_label cke_button__anchor_label"
                                                                                            aria-hidden="false">Anchor</span></a></span><span
                                                                                    class="cke_toolbar_end"></span></span><span
                                                                                id="cke_67" class="cke_toolbar"
                                                                                aria-labelledby="cke_67_label"
                                                                                role="toolbar"><span
                                                                                    id="cke_67_label"
                                                                                    class="cke_voice_label">Insert</span><span
                                                                                    class="cke_toolbar_start"></span><span
                                                                                    class="cke_toolgroup"
                                                                                    role="presentation"><a
                                                                                        id="cke_68"
                                                                                        class="cke_button cke_button__image  cke_button_off" "="" href="javascript:void('Image')" title="Image" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_68_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(194,event);" onfocus="return CKEDITOR.tools.callFunction(195,event);" onmousedown="return CKEDITOR.tools.callFunction(196,event);" onclick="CKEDITOR.tools.callFunction(197,this);return false;"><span class="cke_button_icon cke_button__image_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -936px;background-size:auto;">&nbsp;</span><span id="cke_68_label" class="cke_button_label cke_button__image_label" aria-hidden="false">Image</span></a><a id="cke_69" class="cke_button cke_button__flash  cke_button_off" "=""
                                                                                        href="javascript:void('Flash')"
                                                                                        title="Flash"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_69_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(198,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(199,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(200,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(201,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__flash_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -576px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_69_label"
                                                                                            class="cke_button_label cke_button__flash_label"
                                                                                            aria-hidden="false">Flash</span></a><a
                                                                                        id="cke_70"
                                                                                        class="cke_button cke_button__table  cke_button_off" "="" href="javascript:void('Table')" title="Table" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_70_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(202,event);" onfocus="return CKEDITOR.tools.callFunction(203,event);" onmousedown="return CKEDITOR.tools.callFunction(204,event);" onclick="CKEDITOR.tools.callFunction(205,this);return false;"><span class="cke_button_icon cke_button__table_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1872px;background-size:auto;">&nbsp;</span><span id="cke_70_label" class="cke_button_label cke_button__table_label" aria-hidden="false">Table</span></a><a id="cke_71" class="cke_button cke_button__horizontalrule  cke_button_off" "=""
                                                                                        href="javascript:void('Insert Horizontal Line')"
                                                                                        title="Insert Horizontal Line"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_71_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(206,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(207,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(208,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(209,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__horizontalrule_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -888px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_71_label"
                                                                                            class="cke_button_label cke_button__horizontalrule_label"
                                                                                            aria-hidden="false">Insert
                                                                                            Horizontal Line</span></a><a
                                                                                        id="cke_72"
                                                                                        class="cke_button cke_button__smiley  cke_button_off" "="" href="javascript:void('Smiley')" title="Smiley" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_72_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(210,event);" onfocus="return CKEDITOR.tools.callFunction(211,event);" onmousedown="return CKEDITOR.tools.callFunction(212,event);" onclick="CKEDITOR.tools.callFunction(213,this);return false;"><span class="cke_button_icon cke_button__smiley_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1056px;background-size:auto;">&nbsp;</span><span id="cke_72_label" class="cke_button_label cke_button__smiley_label" aria-hidden="false">Smiley</span></a><a id="cke_73" class="cke_button cke_button__specialchar  cke_button_off" "=""
                                                                                        href="javascript:void('Insert Special Character')"
                                                                                        title="Insert Special Character"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_73_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(214,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(215,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(216,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(217,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__specialchar_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1824px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_73_label"
                                                                                            class="cke_button_label cke_button__specialchar_label"
                                                                                            aria-hidden="false">Insert
                                                                                            Special
                                                                                            Character</span></a><a
                                                                                        id="cke_74"
                                                                                        class="cke_button cke_button__pagebreak  cke_button_off" "="" href="javascript:void('Insert Page Break for Printing')" title="Insert Page Break for Printing" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_74_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(218,event);" onfocus="return CKEDITOR.tools.callFunction(219,event);" onmousedown="return CKEDITOR.tools.callFunction(220,event);" onclick="CKEDITOR.tools.callFunction(221,this);return false;"><span class="cke_button_icon cke_button__pagebreak_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1464px;background-size:auto;">&nbsp;</span><span id="cke_74_label" class="cke_button_label cke_button__pagebreak_label" aria-hidden="false">Insert Page Break for Printing</span></a><a id="cke_75" class="cke_button cke_button__iframe  cke_button_off" "=""
                                                                                        href="javascript:void('IFrame')"
                                                                                        title="IFrame"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_75_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(222,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(223,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(224,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(225,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__iframe_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -912px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_75_label"
                                                                                            class="cke_button_label cke_button__iframe_label"
                                                                                            aria-hidden="false">IFrame</span></a><a
                                                                                        id="cke_76"
                                                                                        class="cke_button cke_button__youtube  cke_button_off" "="" href="javascript:void('Embed Youtube Video')" title="Embed Youtube Video" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_76_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(226,event);" onfocus="return CKEDITOR.tools.callFunction(227,event);" onmousedown="return CKEDITOR.tools.callFunction(228,event);" onclick="CKEDITOR.tools.callFunction(229,this);return false;"><span class="cke_button_icon cke_button__youtube_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/youtube/images/icon.png?t=D8AD);background-position:0 undefinedpx;background-size:16px;">&nbsp;</span><span id="cke_76_label" class="cke_button_label cke_button__youtube_label" aria-hidden="false">Embed Youtube Video</span></a></span><span class="cke_toolbar_end"></span></span><span class="cke_toolbar_break"></span><span id="cke_77" class="cke_toolbar" aria-labelledby="cke_77_label" role="toolbar"><span id="cke_77_label" class="cke_voice_label">Styles</span><span class="cke_toolbar_start"></span><span id="cke_8" class="cke_combo cke_combo__styles  cke_combo_off" role="presentation"><span id="cke_8_label" class="cke_combo_label">Styles</span><a class="cke_combo_button" hidefocus="true" title="Formatting Styles" tabindex="-1" "=""
                                                                                        href="javascript:void('Formatting Styles')"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_8_label"
                                                                                        aria-haspopup="true"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(231,event,this);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(233,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(232,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(230,this);return false;"><span
                                                                                            id="cke_8_text"
                                                                                            class="cke_combo_text cke_combo_inlinelabel">Styles</span><span
                                                                                            class="cke_combo_open"><span
                                                                                                class="cke_combo_arrow"></span></span></a></span><span
                                                                                    id="cke_9"
                                                                                    class="cke_combo cke_combo__format  cke_combo_off"
                                                                                    role="presentation"><span
                                                                                        id="cke_9_label"
                                                                                        class="cke_combo_label">Format</span><a
                                                                                        class="cke_combo_button"
                                                                                        hidefocus="true"
                                                                                        title="Paragraph Format"
                                                                                        tabindex="-1" "="" href="javascript:void('Paragraph Format')" role="button" aria-labelledby="cke_9_label" aria-haspopup="true" onkeydown="return CKEDITOR.tools.callFunction(235,event,this);" onmousedown="return CKEDITOR.tools.callFunction(237,event);" onfocus="return CKEDITOR.tools.callFunction(236,event);" onclick="CKEDITOR.tools.callFunction(234,this);return false;"><span id="cke_9_text" class="cke_combo_text cke_combo_inlinelabel">Format</span><span class="cke_combo_open"><span class="cke_combo_arrow"></span></span></a></span><span id="cke_10" class="cke_combo cke_combo__font  cke_combo_off" role="presentation"><span id="cke_10_label" class="cke_combo_label">Font</span><a class="cke_combo_button" hidefocus="true" title="Font Name" tabindex="-1" "=""
                                                                                        href="javascript:void('Font Name')"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_10_label"
                                                                                        aria-haspopup="true"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(239,event,this);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(241,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(240,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(238,this);return false;"><span
                                                                                            id="cke_10_text"
                                                                                            class="cke_combo_text cke_combo_inlinelabel">Font</span><span
                                                                                            class="cke_combo_open"><span
                                                                                                class="cke_combo_arrow"></span></span></a></span><span
                                                                                    id="cke_11"
                                                                                    class="cke_combo cke_combo__fontsize  cke_combo_off"
                                                                                    role="presentation"><span
                                                                                        id="cke_11_label"
                                                                                        class="cke_combo_label">Size</span><a
                                                                                        class="cke_combo_button"
                                                                                        hidefocus="true"
                                                                                        title="Font Size"
                                                                                        tabindex="-1" "="" href="javascript:void('Font Size')" role="button" aria-labelledby="cke_11_label" aria-haspopup="true" onkeydown="return CKEDITOR.tools.callFunction(243,event,this);" onmousedown="return CKEDITOR.tools.callFunction(245,event);" onfocus="return CKEDITOR.tools.callFunction(244,event);" onclick="CKEDITOR.tools.callFunction(242,this);return false;"><span id="cke_11_text" class="cke_combo_text cke_combo_inlinelabel">Size</span><span class="cke_combo_open"><span class="cke_combo_arrow"></span></span></a></span><span class="cke_toolbar_end"></span></span><span id="cke_78" class="cke_toolbar" aria-labelledby="cke_78_label" role="toolbar"><span id="cke_78_label" class="cke_voice_label">Colors</span><span class="cke_toolbar_start"></span><span class="cke_toolgroup" role="presentation"><a id="cke_79" class="cke_button cke_button__textcolor cke_button_off " "=""
                                                                                        href="javascript:void('Text Color')"
                                                                                        title="Text Color"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_79_label"
                                                                                        aria-haspopup="true"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(246,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(247,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(248,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(249,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__textcolor_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -408px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_79_label"
                                                                                            class="cke_button_label cke_button__textcolor_label"
                                                                                            aria-hidden="false">Text
                                                                                            Color</span><span
                                                                                            class="cke_button_arrow"></span></a><a
                                                                                        id="cke_80"
                                                                                        class="cke_button cke_button__bgcolor cke_button_off " "="" href="javascript:void('Background Color')" title="Background Color" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_80_label" aria-haspopup="true" onkeydown="return CKEDITOR.tools.callFunction(250,event);" onfocus="return CKEDITOR.tools.callFunction(251,event);" onmousedown="return CKEDITOR.tools.callFunction(252,event);" onclick="CKEDITOR.tools.callFunction(253,this);return false;"><span class="cke_button_icon cke_button__bgcolor_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -384px;background-size:auto;">&nbsp;</span><span id="cke_80_label" class="cke_button_label cke_button__bgcolor_label" aria-hidden="false">Background Color</span><span class="cke_button_arrow"></span></a></span><span class="cke_toolbar_end"></span></span><span id="cke_81" class="cke_toolbar" aria-labelledby="cke_81_label" role="toolbar"><span id="cke_81_label" class="cke_voice_label">Tools</span><span class="cke_toolbar_start"></span><span class="cke_toolgroup" role="presentation"><a id="cke_82" class="cke_button cke_button__maximize  cke_button_off" "=""
                                                                                        href="javascript:void('Maximize')"
                                                                                        title="Maximize"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_82_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(254,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(255,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(256,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(257,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__maximize_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1368px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_82_label"
                                                                                            class="cke_button_label cke_button__maximize_label"
                                                                                            aria-hidden="false">Maximize</span></a><a
                                                                                        id="cke_83"
                                                                                        class="cke_button cke_button__showblocks  cke_button_off" "="" href="javascript:void('Show Blocks')" title="Show Blocks" tabindex="-1" hidefocus="true" role="button" aria-labelledby="cke_83_label" aria-haspopup="false" onkeydown="return CKEDITOR.tools.callFunction(258,event);" onfocus="return CKEDITOR.tools.callFunction(259,event);" onmousedown="return CKEDITOR.tools.callFunction(260,event);" onclick="CKEDITOR.tools.callFunction(261,this);return false;"><span class="cke_button_icon cke_button__showblocks_icon" style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 -1752px;background-size:auto;">&nbsp;</span><span id="cke_83_label" class="cke_button_label cke_button__showblocks_label" aria-hidden="false">Show Blocks</span></a></span><span class="cke_toolbar_end"></span></span><span id="cke_84" class="cke_toolbar" aria-labelledby="cke_84_label" role="toolbar"><span id="cke_84_label" class="cke_voice_label">about</span><span class="cke_toolbar_start"></span><span class="cke_toolgroup" role="presentation"><a id="cke_85" class="cke_button cke_button__about  cke_button_off" "=""
                                                                                        href="javascript:void('About CKEditor')"
                                                                                        title="About CKEditor"
                                                                                        tabindex="-1"
                                                                                        hidefocus="true"
                                                                                        role="button"
                                                                                        aria-labelledby="cke_85_label"
                                                                                        aria-haspopup="false"
                                                                                        onkeydown="return CKEDITOR.tools.callFunction(262,event);"
                                                                                        onfocus="return CKEDITOR.tools.callFunction(263,event);"
                                                                                        onmousedown="return CKEDITOR.tools.callFunction(264,event);"
                                                                                        onclick="CKEDITOR.tools.callFunction(265,this);return false;"><span
                                                                                            class="cke_button_icon cke_button__about_icon"
                                                                                            style="background-image:url(http://localhost:8081/project/I2ACrm/staging/ckeditor/plugins/icons.png?t=D8AD);background-position:0 0px;background-size:auto;">&nbsp;</span><span
                                                                                            id="cke_85_label"
                                                                                            class="cke_button_label cke_button__about_label"
                                                                                            aria-hidden="false">About
                                                                                            CKEditor</span></a></span><span
                                                                                    class="cke_toolbar_end"></span></span></span></span>
                                                                    <div id="cke_1_contents"
                                                                        class="cke_contents cke_reset"
                                                                        role="presentation" style="height: 200px;">
                                                                        <span id="cke_91"
                                                                            class="cke_voice_label">Press ALT 0 for
                                                                            help</span><iframe src=""
                                                                            frameborder="0"
                                                                            class="cke_wysiwyg_frame cke_reset"
                                                                            title="Rich Text Editor, description"
                                                                            aria-describedby="cke_91" tabindex="0"
                                                                            allowtransparency="true"
                                                                            style="width: 100%; height: 100%;"></iframe>
                                                                    </div><span id="cke_1_bottom"
                                                                        class="cke_bottom cke_reset_all"
                                                                        role="presentation"
                                                                        style="user-select: none;"><span
                                                                            id="cke_1_resizer"
                                                                            class="cke_resizer cke_resizer_vertical cke_resizer_ltr"
                                                                            title="Resize"
                                                                            onmousedown="CKEDITOR.tools.callFunction(0, event)">◢</span><span
                                                                            id="cke_1_path_label"
                                                                            class="cke_voice_label">Elements
                                                                            path</span><span id="cke_1_path"
                                                                            class="cke_path" role="group"
                                                                            aria-labelledby="cke_1_path_label"><a
                                                                                id="cke_elementspath_86_1"
                                                                                href="javascript:void('body')"
                                                                                tabindex="-1" class="cke_path_item"
                                                                                title="body element"
                                                                                hidefocus="true"
                                                                                onkeydown="return CKEDITOR.tools.callFunction(267,1, event );"
                                                                                onclick="CKEDITOR.tools.callFunction(266,1); return false;"
                                                                                role="button"
                                                                                aria-label="body element">body</a><a
                                                                                id="cke_elementspath_86_0"
                                                                                href="javascript:void('p')"
                                                                                tabindex="-1" class="cke_path_item"
                                                                                title="p element" hidefocus="true"
                                                                                onkeydown="return CKEDITOR.tools.callFunction(267,0, event );"
                                                                                onclick="CKEDITOR.tools.callFunction(266,0); return false;"
                                                                                role="button"
                                                                                aria-label="p element">p</a><span
                                                                                class="cke_path_empty">&nbsp;</span></span></span>
                                                                </div>
                                                            </div>


                                                            <script type="text/javascript">
                                                                var editor = CKEDITOR.replace('description');

                                                                CKFinder.setupCKEditor(editor, 'ckeditor/ckfinder/');
                                                            </script>

                                                        </div>

                                                    </div>


                                                    <div class="col-lg-12">
                                                        <h5>SEO</h5>
                                                    </div>





                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="validationCustom02">Meta Title </label>
                                                            <input type="text" class="form-control redborder"
                                                                id="metaTitle" name="metaTitle" value="">
                                                        </div>
                                                    </div>


                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="validationCustom02">Meta Keyword </label>
                                                            <input type="text" class="form-control redborder"
                                                                id="metaKeyword" name="metaKeyword"
                                                                value="">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label for="validationCustom02">Meta Desctiption</label>
                                                            <textarea name="metaDesctiption" rows="3" class="form-control redborder" id="metaDesctiption"></textarea>
                                                        </div>
                                                    </div>

                                                </div>





                                            </div>


                                        </div>





                                        <div class="row">
                                            <div class="col-lg-12">

                                                <div class="form-group mb-0"
                                                    style="padding: 20px 10px;  border-top: 1px solid #e6e6e6; overflow:hidden; margin-top:20px;">



                                                    <button type="submit" id="savingbutton"
                                                        class="btn btn-secondary"
                                                        onclick="this.form.submit(); this.disabled=true; this.value='Saving...';"
                                                        style="float:right;">
                                                        Save Post
                                                    </button>
                                                    <input autocomplete="false" name="action" type="hidden"
                                                        id="action" value="addwebsiteblogpost">
                                                    <input autocomplete="false" name="editid" type="hidden"
                                                        id="editid" value="100005">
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
