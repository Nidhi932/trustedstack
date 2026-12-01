<?php
$optInMessage = $args['optInMessage'];
$optOutMessage = $args['optOutMessage'];
$optOutContent = $args['optOutContent'];
?>
<style>
    .content button.btn-primary {
        /* background: #2248D0; */
        border-radius: 8px;
        padding: 3px 20px;
        font-size: 18px;
        line-height: 30px;
        color: #fff;
        text-decoration: none;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        font-weight: 700;
        flex-shrink: 0;
        height: max-content;
        margin-bottom: 13px;
        background: linear-gradient(to left, #2248D0 50%, #0C2C9A 50%) right;
        background-size: 200%;
        transition: .25s ease-out;
    }
    .content button.btn-primary:hover{
        background-position: left;
        box-shadow: 0px 12px 20px 0px rgba(38, 74, 201, 0.25);
    }

    .content button.btn-primary svg {
        margin-left: 12px;
        position: relative;
        transition: all .25s ease-in-out;
        right: 0;
    }
    .content button.btn-primary:hover svg{
        right: -4px;
    }

    .cta-title {
        display: flex;
        justify-content: space-between;
    }

    .content a{
        display: inline;
    }

    @media only screen and (max-width:599px) {
        .content button.btn-primary {
            display: flex;
            margin-left: 0;
        }

        .cta-title {
            flex-direction: column;
        }

        .content button.btn-primary {
            margin-top: 18px;
        }
    }
</style>
<div id="opt-out-section" style="display: none">
    <button id="opt-out-btn" class="et_pb_button btn-primary btn opt-btn">Opt Out

    <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.6667 9L9.66667 17M1 9H17.6667H1ZM17.6667 9L9.66667 1L17.6667 9Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
    </button>
</div>
<div id="opt-in-section" style="display: none">
    <p><?php echo $optOutMessage; ?></p>
    <button id="opt-in-btn" class="et_pb_button btn-primary btn opt-btn">Opt In
    <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.6667 9L9.66667 17M1 9H17.6667H1ZM17.6667 9L9.66667 1L17.6667 9Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
    </button>
    <p><?php echo $optOutContent; ?></p>
</div>
