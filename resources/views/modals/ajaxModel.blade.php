<?php
/**
 * Created by PhpStorm.
 * User: AD
 * Date: 18/9/2021
 * Time: 11:46 PM
 */
?>
<div class="modal ajax-model-wrapper"   id="ajaxModal" role="dialog" aria-labelledby="confirmDeleteLabel" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog mini-modal">
        <div class="modal-content">
            <div class="modal-header text-white">
                <h4 id="ajaxModalTitle" class="modal-title">
                    Add
                </h4>
                <button type="button" class="close btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>

            </div>
            <div id="ajaxModalContent"></div>
            <div id="ajaxModalOriginalContent" class="d-none">
                <div class="original-modal-body">
                    <div class="circle-loader"></div>
                </div>
{{--                <div class="modal-footer">--}}
{{--                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>--}}
{{--                </div>--}}
            </div>
        </div>
    </div>
</div>

