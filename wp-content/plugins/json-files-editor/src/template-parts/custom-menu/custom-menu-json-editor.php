<div class="container">
    <div class="header-wrap">
        <h2>JSON Files Editor</h2>
        <button class="rollback-btn">Rollback <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="15" height="15" viewBox="0,0,256,256">
        <g fill-opacity="0" fill="#dddddd" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal"><path d="M0,256v-256h256v256z" id="bgRectangle"></path></g><g fill="#2e7cc7" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal"><g transform="scale(5.33333,5.33333)"><path d="M24,4c-11.02793,0 -20,8.97207 -20,20c0,11.02793 8.97207,20 20,20c11.02793,0 20,-8.97207 20,-20c0,-11.02793 -8.97207,-20 -20,-20zM24,7c9.40662,0 17,7.59339 17,17c0,9.40661 -7.59338,17 -17,17c-9.40661,0 -17,-7.59339 -17,-17c0,-9.40661 7.59339,-17 17,-17zM24,14c-1.10457,0 -2,0.89543 -2,2c0,1.10457 0.89543,2 2,2c1.10457,0 2,-0.89543 2,-2c0,-1.10457 -0.89543,-2 -2,-2zM23.97656,20.97852c-0.82766,0.01293 -1.48843,0.69381 -1.47656,1.52148v11c-0.00765,0.54095 0.27656,1.04412 0.74381,1.31683c0.46725,0.27271 1.04514,0.27271 1.51238,0c0.46725,-0.27271 0.75146,-0.77588 0.74381,-1.31683v-11c0.00582,-0.40562 -0.15288,-0.7963 -0.43991,-1.08296c-0.28703,-0.28666 -0.67792,-0.44486 -1.08353,-0.43852z"></path></g></g>
        </svg></button>
        <div class="note">This button will rollback up to 1 backup version of the current file.</div>
    </div>
    <form id="update-json-file">
        <div class="input-cont">
            <label for="file-name-dropdown">Select File:</label>
            <select name="file-name-dropdown" id="file-name-dropdown">
                <?php foreach ($args['json_files_config'] as $fileName => $fileConfig) {?>
                    <option class="dropdown-option" data-id=<?php echo $fileConfig['domId'] ?>> <?php echo $fileConfig['path'].$fileConfig['fileName']; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="input-cont">
            <div class="label-cont">
                <label for="json-data" class='textarea-label'>Edit JSON:</label>
                <span class="json-msg">Error message</span>
            </div>
                <?php foreach ($args['json_files_config'] as $fileName => $fileConfig) { ?>
                    <div class="textarea-wrapper">
                    <textarea name="json-data" id=<?php echo $fileConfig['domId']?> class="json-textareas" placeholder="Add JSON Content" disabled style="display: none;" ><?php 
                        if(file_exists(ABSPATH . $fileConfig['path'].$fileConfig['fileName'])){
                            $jsonData = file_get_contents(ABSPATH . $fileConfig['path'].$fileConfig['fileName']);
                            echo $jsonData;
                        } else {
                            echo $fileConfig['path'].$fileConfig['fileName'] . " file doesn't exist";
                        }
                        
                    ?></textarea>
                    <?php if(array_key_exists($fileConfig['fileName'], $args['file_last_edited_info']) && !empty($args['file_last_edited_info'])): $fileLastModified = $args['file_last_edited_info'][$fileConfig['fileName']] ?>
                        <label class="last-modified-label" for="json-data">Last modified by: <strong><?php echo $fileLastModified['lastModifiedBy'] ?></strong> on <strong><?php echo $fileLastModified['lastModifiedOn']?></strong></label>
                    <?php endif?>
                    </div>
            <?php } ?>
        </div>
        <div class="input-cont">
            <a class="json-file-link" target="_blank"></a>
            <div class="button-cont">
                <button class="prettify-btn">Validate & Prettify <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M12 6v3l4-4-4-4v3c-4.42 0-8 3.58-8 8 0 1.57.46 3.03 1.24 4.26L6.7 14.8c-.45-.83-.7-1.79-.7-2.8 0-3.31 2.69-6 6-6zm6.76 1.74L17.3 9.2c.44.84.7 1.79.7 2.8 0 3.31-2.69 6-6 6v-3l-4 4 4 4v-3c4.42 0 8-3.58 8-8 0-1.57-.46-3.03-1.24-4.26z"/></svg></button>
                <input type="submit" class="update-file-btn" disabled value="SAVE CHANGES" id="submit-btn">
            </div>
        </div>
    </form>
</div>
<div class="toast" style="display:none;">
    <p class="toast-message">Toast Message</p>
    <button class="close-toast">&times;</button>
</div>