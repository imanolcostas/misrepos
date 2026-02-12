(function (blocks, element, i18n, serverSideRender) {
	const el = element.createElement;
	const __ = i18n.__;
	const ServerSideRender = serverSideRender;

	blocks.registerBlockType('merch/template-part', {
		edit: function () {
			return el(ServerSideRender, {
				block: 'merch/template-part'
			});
		},
		save: function () {
			return null;
		}
	});
})(window.wp.blocks, window.wp.element, window.wp.i18n, window.wp.serverSideRender);
