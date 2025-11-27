/**
 * @license Copyright (c) 2003-2014, CKSource - Frederico Knabben. All rights reserved.
 * For licensing, see LICENSE.md or http://ckeditor.com/license
 */

CKEDITOR.editorConfig = function( config ) {
    var roxyFileman = 'http://127.0.01/build_with_new_cp/js/ckeditor/fileman/index.html';
	// Define changes to default configuration here. For example:
	 config.language = 'ar';
	// config.uiColor = '#AADC6E';
    config.filebrowserBrowseUrl = roxyFileman;
    config.filebrowserUploadUrl = roxyFileman+'?type=image';
};
