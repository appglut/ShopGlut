import React from 'react';
import { ConfigProvider } from 'antd';
import { applyFilters } from '../extend';

/** antd theme of every ShopGlut page (add-ons can adjust it with the shopglut.theme filter). */
export default function Root({ children }) {
  const theme = applyFilters('shopglut.theme', {
    token: { colorPrimary: '#e94560', colorLink: '#e94560', colorLinkHover: '#c93a52', colorLinkActive: '#c93a52', borderRadius: 8, fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", sans-serif' },
  });
  return <ConfigProvider theme={theme}>{children}</ConfigProvider>;
}
