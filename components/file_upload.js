document.querySelectorAll( '[data-file-upload]' ).forEach( ( upload ) => {
    const input = upload.querySelector( '[data-file-upload-input]' );
    const button = upload.querySelector( '[data-file-upload-button]' );
    const buttonText = upload.querySelector( '[data-file-upload-button-text]' );
    const name = upload.querySelector( '[data-file-upload-name]' );
    const visual = upload.querySelector( '[data-file-upload-visual]' );
    const deleteBtn = upload.querySelector( '[data-file-upload-delete]' );
    const defaultLabel = upload.dataset.defaultLabel || 'Upload File';
    const defaultIcon = upload.dataset.defaultIcon || 'bi-file-earmark';
    let previewUrl = '';

    button.addEventListener( 'click', () => input.click() );
    input.addEventListener( 'change', () => {
        const file = input.files[0];
        if ( !file ) {
            return;
        }
        if ( deleteBtn ) {
            const targetId = deleteBtn.getAttribute( 'data-file-upload-delete' );
            if ( targetId ) {
                const targetInput = document.getElementById( targetId );
                if ( targetInput ) {
                    targetInput.value = '0';
                }
            }
        }
        if ( buttonText ) {
            buttonText.textContent = 'Replace';
        }
        if ( name ) {
            name.textContent = file.name;
            name.removeAttribute( 'href' );
            name.removeAttribute( 'target' );
            name.removeAttribute( 'rel' );
        }
        if ( upload.dataset.fileKind === 'image' ) {
            if ( previewUrl ) {
                URL.revokeObjectURL( previewUrl );
            }
            previewUrl = URL.createObjectURL( file );
            const image = document.createElement( 'img' );
            image.src = previewUrl;
            image.alt = 'Selected image preview';
            visual.replaceChildren( image );
        }
        if ( upload.dataset.autoSubmit === 'true' ) {
            input.form.requestSubmit();
        }
    } );

    if ( deleteBtn ) {
        deleteBtn.addEventListener( 'click', () => {
            const targetId = deleteBtn.getAttribute( 'data-file-upload-delete' );
            if ( targetId ) {
                const targetInput = document.getElementById( targetId );
                if ( targetInput ) {
                    targetInput.value = '1';
                }
            }
            input.value = '';
            if ( previewUrl ) {
                URL.revokeObjectURL( previewUrl );
                previewUrl = '';
            }
            const iconElem = document.createElement( 'i' );
            iconElem.className = 'bi ' + defaultIcon;
            iconElem.setAttribute( 'aria-hidden', 'true' );
            visual.replaceChildren( iconElem );

            if ( name ) {
                name.textContent = defaultLabel;
                name.removeAttribute( 'href' );
                name.removeAttribute( 'target' );
                name.removeAttribute( 'rel' );
            }

            if ( buttonText ) {
                buttonText.textContent = 'Upload';
            }

            deleteBtn.hidden = true;
        } );
    }

    window.addEventListener( 'beforeunload', () => {
        if ( previewUrl ) {
            URL.revokeObjectURL( previewUrl );
        }
    } );
} );
