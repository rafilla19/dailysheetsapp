<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("filling_kemas/add");
$can_edit = ACL::is_allowed("filling_kemas/edit");
$can_view = ACL::is_allowed("filling_kemas/view");
$can_delete = ACL::is_allowed("filling_kemas/delete");
?>
<?php
$comp_model = new SharedController;
$page_element_id = "list-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
//Page Data From Controller
$view_data = $this->view_data;
$records = $view_data->records;
$record_count = $view_data->record_count;
$total_records = $view_data->total_records;
$field_name = $this->route->field_name;
$field_value = $this->route->field_value;
$view_title = $this->view_title;
$show_header = $this->show_header;
$show_footer = $this->show_footer;
$show_pagination = $this->show_pagination;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="list"  data-display-type="table" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if( $show_header == true ){
    ?>
    <div  class="p-3 mb-3">
        <div class="container-fluid">
            <div class="row ">
                <div class="col-md-12 comp-grid">
                </div>
                <div class="col-sm-12 ">
                    <div class=""><div class="background">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <div id="timestamp-container" class="background-time d-flex flex-column justify-content-center align-items-center">
                        <h2 id="date" class="record-title font-weight-bold"></h2>
                        <h1 id="time" class="record-title font-weight-bold"></h1>
                    </div>
                    <style>
                        .background-time {
                        position: fixed;
                        width: 100vw;
                        height: 100vh;
                        top: 0;
                        left: 0;
                        overflow: hidden;
                        }
                        .overlay {
                        position: fixed;
                        width: 100vw;
                        height: 100vh;
                        top: 0;
                        left: 0;
                        overflow: hidden;
                        }
                        html,
                        body {
                        margin: 0;
                        min-height: 100%;
                        background-color: #f2f2f2;
                        }
                        @keyframes move {
                        100% {
                        transform: translate3d(0, 0, 1px) rotate(360deg);
                        }
                        }
                        .background {
                        position: fixed;
                        width: 100vw;
                        height: 100vh;
                        top: 0;
                        left: 0;
                        background: #ffffff;
                        overflow: hidden;
                        }
                        .background span {
                        width: 25vmin;
                        height: 25vmin;
                        border-radius: 25vmin;
                        backface-visibility: hidden;
                        position: absolute;
                        animation: move;
                        animation-duration: 45;
                        animation-timing-function: linear;
                        animation-iteration-count: infinite;
                        }
                        .background span:nth-child(0) {
                        color: #00ff62;
                        top: 64%;
                        left: 74%;
                        animation-duration: 19s;
                        animation-delay: -49s;
                        transform-origin: -9vw -4vh;
                        box-shadow: 50vmin 0 6.933459949418126vmin currentColor;
                        }
                        .background span:nth-child(1) {
                        color: #ff004c;
                        top: 54%;
                        left: 81%;
                        animation-duration: 38s;
                        animation-delay: -10s;
                        transform-origin: -6vw -5vh;
                        box-shadow: -50vmin 0 6.5229547595886785vmin currentColor;
                        }
                        .background span:nth-child(2) {
                        color: #ff004c;
                        top: 49%;
                        left: 68%;
                        animation-duration: 36s;
                        animation-delay: -1s;
                        transform-origin: -17vw 11vh;
                        box-shadow: 50vmin 0 7.239676169391837vmin currentColor;
                        }
                        .background span:nth-child(3) {
                        color: #00ff62;
                        top: 9%;
                        left: 19%;
                        animation-duration: 48s;
                        animation-delay: -44s;
                        transform-origin: -12vw -3vh;
                        box-shadow: 50vmin 0 6.998434417597222vmin currentColor;
                        }
                        .background span:nth-child(4) {
                        color: #00ff62;
                        top: 24%;
                        left: 2%;
                        animation-duration: 46s;
                        animation-delay: -46s;
                        transform-origin: 18vw 4vh;
                        box-shadow: 50vmin 0 6.978491299364853vmin currentColor;
                        }
                        .background span:nth-child(5) {
                        color: #fff700;
                        top: 87%;
                        left: 53%;
                        animation-duration: 32s;
                        animation-delay: -42s;
                        transform-origin: 7vw -2vh;
                        box-shadow: -50vmin 0 6.677599041571589vmin currentColor;
                        }
                        .background span:nth-child(6) {
                        color: #00ff62;
                        top: 71%;
                        left: 41%;
                        animation-duration: 14s;
                        animation-delay: -22s;
                        transform-origin: 2vw 20vh;
                        box-shadow: 50vmin 0 6.805026639927489vmin currentColor;
                        }
                    </style>
                    <script>
                        function updateTimestamp() {
                        const now = new Date();
                        const monthNames = [
                        "January", "February", "March", "April", "May", "June",
                        "July", "August", "September", "October", "November", "December"
                        ];
                        const day = now.getDate();
                        const month = monthNames[now.getMonth()];
                        const year = now.getFullYear();
                        const hours = String(now.getHours()).padStart(2, '0');
                        const minutes = String(now.getMinutes()).padStart(2, '0');
                        const seconds = String(now.getSeconds()).padStart(2, '0');
                        const date = `Waktu di <strong>Cikarang</strong>, ${day} ${month} ${year}`;
                        const time = `${hours}:${minutes}:${seconds}`;
                        $('#date').html(date);
                        $('#time').text(time);
                        }
                        setInterval(updateTimestamp, 1000);
                    </script>
                    <style>
                        html,
                        body {
                        margin: 0;
                        padding: 0;
                        height: 100%;
                        width: 100%;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        background-color: #f0f0f0;
                        /* Light background color */
                        }
                        #timestamp-container {
                        text-align: center;
                        }
                        #date {
                        font-size: 4rem;
                        /* Adjust size for date */
                        color: #333;
                        /* Text color for date */
                        }
                        #time {
                        font-size: 26rem;
                        /* Larger size for time */
                        font-weight: bold;
                        color: #111;
                        /* Text color for time */
                        }
                        .footer {
                        display: none;
                        }
                        /* Media Queries for Responsiveness */
                        @media (max-width: 1280px) {
                        #time {
                        font-size: 15rem;
                        }
                        #date {
                        font-size: 3rem;
                        }
                        }
                        @media (max-width: 768px) {
                        #time {
                        font-size: 10rem;
                        }
                        #date {
                        font-size: 2rem;
                        }
                        }
                        @media (max-width: 480px) {
                        #time {
                        font-size: 6rem;
                        }
                        #date {
                        font-size: 1.5rem;
                        }
                        }
                    </style></div>
                </div>
            </div>
        </div>
    </div>
    <?php
    }
    ?>
    <div  class="">
        <div class="container-fluid d-none">
            <div class="row ">
                <div class="col-md-12 comp-grid">
                    <?php $this :: display_page_errors(); ?>
                    <div  class=" animated fadeIn page-content">
                        <div id="filling_kemas-jam-records">
                            <div id="page-report-body" class="table-responsive">
                                <table class="table  table-striped table-sm text-left">
                                    <thead class="table-header bg-light">
                                        <tr>
                                            <?php if($can_delete){ ?>
                                            <th class="td-checkbox">
                                                <label class="custom-control custom-checkbox custom-control-inline">
                                                    <input class="toggle-check-all custom-control-input" type="checkbox" />
                                                    <span class="custom-control-label"></span>
                                                </label>
                                            </th>
                                            <?php } ?>
                                            <th class="td-sno">#</th>
                                            <th  class="td-status"> Status</th>
                                            <th  class="td-actual_pack"> Actual Pack</th>
                                            <th  class="td-waste_pack_lain"> Waste Pack Lain</th>
                                            <th class="td-btn"></th>
                                        </tr>
                                    </thead>
                                    <?php
                                    if(!empty($records)){
                                    ?>
                                    <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                        <!--record-->
                                        <?php
                                        $counter = 0;
                                        foreach($records as $data){
                                        $rec_id = (!empty($data['id']) ? urlencode($data['id']) : null);
                                        $counter++;
                                        ?>
                                        <tr>
                                            <?php if($can_delete){ ?>
                                            <th class=" td-checkbox">
                                                <label class="custom-control custom-checkbox custom-control-inline">
                                                    <input class="optioncheck custom-control-input" name="optioncheck[]" value="<?php echo $data['id'] ?>" type="checkbox" />
                                                        <span class="custom-control-label"></span>
                                                    </label>
                                                </th>
                                                <?php } ?>
                                                <th class="td-sno"><?php echo $counter; ?></th>
                                                <td class="td-status">
                                                    <span <?php if($can_edit){ ?> data-source='<?php echo json_encode_quote(Menu :: $status); ?>' 
                                                        data-value="<?php echo $data['status']; ?>" 
                                                        data-pk="<?php echo $data['id'] ?>" 
                                                        data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                        data-name="status" 
                                                        data-title="Select a value ..." 
                                                        data-placement="left" 
                                                        data-toggle="click" 
                                                        data-type="select" 
                                                        data-mode="popover" 
                                                        data-showbuttons="left" 
                                                        class="is-editable" <?php } ?>>
                                                        <?php echo $data['status']; ?> 
                                                    </span>
                                                </td>
                                                <td class="td-actual_pack"> <?php echo $data['actual_pack']; ?></td>
                                                <td class="td-waste_pack_lain"> <?php echo $data['waste_pack_lain']; ?></td>
                                                <th class="td-btn">
                                                    <?php if($can_view){ ?>
                                                    <a class="btn btn-sm btn-success has-tooltip" title="View Record" href="<?php print_link("filling_kemas/view/$rec_id"); ?>">
                                                        <i class="fa fa-eye"></i> View
                                                    </a>
                                                    <?php } ?>
                                                    <?php if($can_edit){ ?>
                                                    <a class="btn btn-sm btn-info has-tooltip" title="Edit This Record" href="<?php print_link("filling_kemas/edit/$rec_id"); ?>">
                                                        <i class="fa fa-edit"></i> Edit
                                                    </a>
                                                    <?php } ?>
                                                    <?php if($can_delete){ ?>
                                                    <a class="btn btn-sm btn-danger has-tooltip record-delete-btn" title="Delete this record" href="<?php print_link("filling_kemas/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
                                                        <i class="fa fa-times"></i>
                                                        Delete
                                                    </a>
                                                    <?php } ?>
                                                </th>
                                            </tr>
                                            <?php 
                                            }
                                            ?>
                                            <!--endrecord-->
                                        </tbody>
                                        <tbody class="search-data" id="search-data-<?php echo $page_element_id; ?>"></tbody>
                                        <?php
                                        }
                                        ?>
                                    </table>
                                    <?php 
                                    if(empty($records)){
                                    ?>
                                    <h4 class="bg-light text-center border-top text-muted animated bounce  p-3">
                                        <i class="fa fa-ban"></i> No record found
                                    </h4>
                                    <?php
                                    }
                                    ?>
                                </div>
                                <?php
                                if( $show_footer && !empty($records)){
                                ?>
                                <div class=" border-top mt-2">
                                    <div class="row justify-content-center">    
                                        <div class="col-md-auto justify-content-center">    
                                            <div class="p-3 d-flex justify-content-between">    
                                                <?php if($can_delete){ ?>
                                                <button data-prompt-msg="Are you sure you want to delete these records?" data-display-style="modal" data-url="<?php print_link("filling_kemas/delete/{sel_ids}/?csrf_token=$csrf_token&redirect=$current_page"); ?>" class="btn btn-sm btn-danger btn-delete-selected d-none">
                                                    <i class="fa fa-times"></i> Delete Selected
                                                </button>
                                                <?php } ?>
                                                <div class="dropup export-btn-holder mx-1">
                                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fa fa-save"></i> Export
                                                    </button>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <?php $export_print_link = $this->set_current_page_link(array('format' => 'print')); ?>
                                                        <a class="dropdown-item export-link-btn" data-format="print" href="<?php print_link($export_print_link); ?>" target="_blank">
                                                            <img src="<?php print_link('assets/images/print.png') ?>" class="mr-2" /> PRINT
                                                            </a>
                                                            <?php $export_pdf_link = $this->set_current_page_link(array('format' => 'pdf')); ?>
                                                            <a class="dropdown-item export-link-btn" data-format="pdf" href="<?php print_link($export_pdf_link); ?>" target="_blank">
                                                                <img src="<?php print_link('assets/images/pdf.png') ?>" class="mr-2" /> PDF
                                                                </a>
                                                                <?php $export_word_link = $this->set_current_page_link(array('format' => 'word')); ?>
                                                                <a class="dropdown-item export-link-btn" data-format="word" href="<?php print_link($export_word_link); ?>" target="_blank">
                                                                    <img src="<?php print_link('assets/images/doc.png') ?>" class="mr-2" /> WORD
                                                                    </a>
                                                                    <?php $export_csv_link = $this->set_current_page_link(array('format' => 'csv')); ?>
                                                                    <a class="dropdown-item export-link-btn" data-format="csv" href="<?php print_link($export_csv_link); ?>" target="_blank">
                                                                        <img src="<?php print_link('assets/images/csv.png') ?>" class="mr-2" /> CSV
                                                                        </a>
                                                                        <?php $export_excel_link = $this->set_current_page_link(array('format' => 'excel')); ?>
                                                                        <a class="dropdown-item export-link-btn" data-format="excel" href="<?php print_link($export_excel_link); ?>" target="_blank">
                                                                            <img src="<?php print_link('assets/images/xsl.png') ?>" class="mr-2" /> EXCEL
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col">   
                                                                <?php
                                                                if($show_pagination == true){
                                                                $pager = new Pagination($total_records, $record_count);
                                                                $pager->route = $this->route;
                                                                $pager->show_page_count = true;
                                                                $pager->show_record_count = true;
                                                                $pager->show_page_limit =true;
                                                                $pager->limit_count = $this->limit_count;
                                                                $pager->show_page_number_list = true;
                                                                $pager->pager_link_range=5;
                                                                $pager->render();
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
