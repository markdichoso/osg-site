'use client';

export default function Footer() {
  const quickLinks = [
    { name: 'About OSG', href: '/about' },
    { name: 'Services', href: '/services' },
    { name: 'Procurement', href: '/procurement' },
    { name: 'Directory', href: '/directory' },
    { name: 'News & Updates', href: '/news' },
    { name: 'Contact Us', href: '/contact' }
  ];

  const services = [
    { name: 'Legal Services', href: '/services#legal' },
    { name: 'Advisory Services', href: '/services#advisory' },
    { name: 'Litigation Support', href: '/services#litigation' },
    { name: 'Document Processing', href: '/services#documents' }
  ];

  const legal = [
    { name: 'Privacy Policy', href: '/privacy' },
    { name: 'Terms of Service', href: '/terms' },
    { name: 'Accessibility', href: '/accessibility' },
    { name: 'Sitemap', href: '/sitemap' }
  ];

  return (
    <footer className="bg-gray-900 text-white">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <div className="lg:col-span-1">
            <div className="flex items-center space-x-3 mb-4">
              <div className="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                <i className="ri-government-line text-white text-lg"></i>
              </div>
              <div>
                <h3 className="font-bold text-lg">OSG</h3>
                <p className="text-sm text-gray-400">Republic of the Philippines</p>
              </div>
            </div>
            <p className="text-gray-400 mb-4">
              The Office of the Solicitor General is the law firm of the Republic of the Philippines, representing the Government in all legal proceedings.
            </p>
            <div className="flex space-x-4">
              <a href="#" className="text-gray-400 hover:text-blue-400 transition-colors">
                <i className="ri-facebook-fill text-xl"></i>
              </a>
              <a href="#" className="text-gray-400 hover:text-blue-400 transition-colors">
                <i className="ri-twitter-fill text-xl"></i>
              </a>
              <a href="#" className="text-gray-400 hover:text-blue-400 transition-colors">
                <i className="ri-youtube-fill text-xl"></i>
              </a>
              <a href="#" className="text-gray-400 hover:text-blue-400 transition-colors">
                <i className="ri-linkedin-fill text-xl"></i>
              </a>
            </div>
          </div>

          <div>
            <h4 className="font-semibold text-lg mb-4">Quick Links</h4>
            <ul className="space-y-2">
              {quickLinks.map((link) => (
                <li key={link.name}>
                  <a href={link.href} className="text-gray-400 hover:text-blue-400 transition-colors">
                    {link.name}
                  </a>
                </li>
              ))}
            </ul>
          </div>

          <div>
            <h4 className="font-semibold text-lg mb-4">Services</h4>
            <ul className="space-y-2">
              {services.map((service) => (
                <li key={service.name}>
                  <a href={service.href} className="text-gray-400 hover:text-blue-400 transition-colors">
                    {service.name}
                  </a>
                </li>
              ))}
            </ul>
          </div>

          <div>
            <h4 className="font-semibold text-lg mb-4">Legal</h4>
            <ul className="space-y-2 mb-6">
              {legal.map((item) => (
                <li key={item.name}>
                  <a href={item.href} className="text-gray-400 hover:text-blue-400 transition-colors">
                    {item.name}
                  </a>
                </li>
              ))}
            </ul>
            
            <div className="bg-gray-800 p-4 rounded-lg">
              <h5 className="font-semibold mb-2">Contact Information</h5>
              <p className="text-sm text-gray-400 mb-1">
                <i className="ri-map-pin-line mr-2"></i>
                134 Amorsolo Street, Legaspi Village, Makati City
              </p>
              <p className="text-sm text-gray-400 mb-1">
                <i className="ri-phone-line mr-2"></i>
                +63 2 8818-9433
              </p>
              <p className="text-sm text-gray-400">
                <i className="ri-mail-line mr-2"></i>
                info@osg.gov.ph
              </p>
            </div>
          </div>
        </div>

        <div className="border-t border-gray-800 mt-8 pt-8">
          <div className="flex flex-col md:flex-row justify-between items-center">
            <p className="text-gray-400 text-sm">
              © 2024 Office of the Solicitor General. All rights reserved.
            </p>
            <div className="flex items-center space-x-4 mt-4 md:mt-0">
              <span className="text-gray-400 text-sm">Powered by</span>
              <span className="text-blue-400 font-semibold">Government of the Philippines</span>
            </div>
          </div>
        </div>
      </div>
    </footer>
  );
}