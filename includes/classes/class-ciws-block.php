<?php
defined( 'ABSPATH' ) || exit;

/**
 * Keep 1.0.7's static block valid in the editor and supply both links on the site.
 */
class CIWS_Block {
    public static function render( $content, $block ) {
        $attrs = $block['attrs'] ?? array();
        if ( '' !== ( $attrs['accountId'] ?? '' ) ) {
            $row     = CIWS_Library::get_account_row_by_id( $attrs['accountId'] );
            $details = $row ? maybe_unserialize( $row->ciws_account_details ) : array();
            if ( empty( $details['account'] ) || ! is_array( $details['account'] ) ) {
                return '';
            }
            if ( ! CIWS_Library::is_online( $details['account'] ) ) {
                return '<span class="ciws-unavailable">' . esc_html( $row->account_name ) . ' — '
                    . esc_html__( 'Currently offline. Please try again later.', 'chat-in-website' ) . '</span>';
            }
        }

        // The number and message can be edited independently of the selected account.
        // Older blocks sometimes stored the phone as the desktop mode, which opened API.
        $desktop = ( $attrs['desktopURLType'] ?? 'web' ) === 'web' ? 'web' : 'api';
        $mobile  = ( $attrs['mobileURLType'] ?? 'api' ) === 'web' ? 'protocol' : 'api';
        $urls    = CIWS_Library::chat_urls(
            $attrs['phoneNumber'] ?? '',
            CIWS_Library::expand_message( $attrs['defaultMessage'] ?? 'Hello, I need assistance!' ),
            $desktop,
            $mobile
        );
        if ( empty( $urls['desktop'] ) || empty( $urls['mobile'] ) ) {
            return '';
        }

        // Improve contrast for the original light green on white without changing saved blocks.
        if ( '#5bd26d' === ( $attrs['buttonFillColor'] ?? '#5bd26d' ) &&
            '#ffffff' === ( $attrs['buttonTextColor'] ?? '#ffffff' ) ) {
            $wrapper = new WP_HTML_Tag_Processor( $content );
            if ( $wrapper->next_tag( array( 'class_name' => 'ciws-button' ) ) ) {
                $style = $wrapper->get_attribute( 'style' );
                if ( is_string( $style ) && false !== strpos( $style, '#5bd26d' ) ) {
                    $wrapper->set_attribute( 'style', str_replace( '#5bd26d', '#087847', $style ) );
                    $content = $wrapper->get_updated_html();
                }
            }
        }

        // Duplicate only the saved anchor. Keep its icon, custom colours and label intact.
        $start = strpos( $content, '<a ' );
        $end   = strpos( $content, '</a>' );
        if ( false === $start || false === $end || $end < $start ) {
            return $content;
        }
        $length = $end + 4 - $start;
        $anchor = substr( $content, $start, $length );
        $links  = '';
        foreach ( array( 'desktop', 'mobile' ) as $device ) {
            $tag = new WP_HTML_Tag_Processor( $anchor );
            if ( ! $tag->next_tag( array( 'tag_name' => 'A', 'class_name' => 'ciws-computer-url' ) ) ) {
                return $content;
            }
            // set_attribute( 'href', ... ) calls esc_url(), stripping encoded line breaks.
            // chat_urls() constructs the fixed HTTPS host and encodes each message.
            $tag->remove_attribute( 'href' );
            if ( 'mobile' === $device ) {
                $tag->remove_class( 'ciws-computer-url' );
                $tag->add_class( 'ciws-mobile-url' );
            }
            $links .= '<a href="' . esc_attr( $urls[ $device ] ) . '"' . substr( $tag->get_updated_html(), 2 );
        }
        return substr_replace( $content, $links, $start, $length );
    }
}

add_filter( 'render_block_ciwp/whatsapp-icon', array( 'CIWS_Block', 'render' ), 10, 2 );
