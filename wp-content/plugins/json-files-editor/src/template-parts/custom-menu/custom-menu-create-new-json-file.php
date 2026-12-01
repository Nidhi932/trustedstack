<div class="container">
    <h2>Add New JSON File</h2>
    <div class="info-message-wrap">
        <span class="info-svg">
            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0,0,256,256">
                <g fill="#141517" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal"><g transform="scale(5.12,5.12)"><path d="M25,2c-12.703,0 -23,10.297 -23,23c0,12.703 10.297,23 23,23c12.703,0 23,-10.297 23,-23c0,-12.703 -10.297,-23 -23,-23zM25,11c1.657,0 3,1.343 3,3c0,1.657 -1.343,3 -3,3c-1.657,0 -3,-1.343 -3,-3c0,-1.657 1.343,-3 3,-3zM29,38h-2h-4h-2v-2h2v-13h-2v-2h2h4v2v13h2z"></path></g></g>
            </svg>
        </span>
        <span class="info-message">Kindly notify developers before creating a new JSON file to ensure proper integration by updating the file path in the configuration.</span>
    </div>
    <form class='add-json' id="add-new-json-file-form">
        <div class="input-cont">
            <label for="file-name-input"><span class="required-asterisk">*</span>File Name:</label>
            <input type="text" name="file-name" required id="file-name-input" placeholder="Enter file name (eg.json)">
        </div>
        <div class="input-cont checkbox-cont">
            <input type="checkbox" id="is-directory-checkbox" name="is-in-directory">
            <label for="is-directory-checkbox">Add file in folder</label>
        </div>
        <div class="input-cont path-input" style="display: none">
            <label for="file-path-input"><span class="required-asterisk">*</span>File path:</label>
            <input type="text" name="file-path" required disabled id="file-path-input" placeholder="Enter file path (eg: etc/etc/)">
        </div>
        <div class="input-cont">
            <div class="label-cont">
                <label for="json-data" class='textarea-label'><span class="required-asterisk">*</span>Add JSON:</label>
                <span class="json-msg">Error message</span>
            </div>
            <textarea name="json-data" id="new-json-file-content" class="json-textareas" placeholder="Enter JSON content"></textarea>
        </div>
        <div class="input-cont">
            <div class="button-cont">
                <button class="prettify-btn">Validate & Prettify <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M12 6v3l4-4-4-4v3c-4.42 0-8 3.58-8 8 0 1.57.46 3.03 1.24 4.26L6.7 14.8c-.45-.83-.7-1.79-.7-2.8 0-3.31 2.69-6 6-6zm6.76 1.74L17.3 9.2c.44.84.7 1.79.7 2.8 0 3.31-2.69 6-6 6v-3l-4 4 4 4v-3c4.42 0 8-3.58 8-8 0-1.57-.46-3.03-1.24-4.26z"/></svg></button>
                <input type="submit" class="create-new-file" value="CREATE FILE" id="submit-btn">
            </div>
        </div>
    </form>
</div>
<div class="container">
    <h2>All JSON Files</h2>
    <table class="wp-list-table widefat fixed striped table-view-list">
        <thead>
            <tr>
                <th>File Name</th>
                <th>File Path</th>
                <th>File URL</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($args['json_files_config'] as $fileName => $fileConfig) { ?>
                <tr class="table-row">
                    <td>
                        <?php echo $fileConfig['fileName'] ?>
                    </td>
                    <td>
                        <?php echo empty($fileConfig['path']) ? '/' : $fileConfig['path'] ?>
                    </td>
                    <td><a target="_BLANK" href="<?php echo home_url() ?><?php echo $fileName ?>">
                            <?php echo home_url() ?><?php echo $fileName ?>
                        </a></td>
                    </td>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<div class="toast" style="display:none;">
    <p class="toast-message">Toast Message</p>
    <button class="close-toast">&times;</button>
</div>