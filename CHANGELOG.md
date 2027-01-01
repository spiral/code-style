# Changelog

## [2.4.1](https://github.com/spiral/code-style/compare/v2.4.0...v2.4.1) (2027-01-01)


### Bug Fixes

* require php-cs-fixer/shim 3.88 for the renamed rule sets ([#37](https://github.com/spiral/code-style/issues/37)) ([224b29b](https://github.com/spiral/code-style/commit/224b29b0d346efa77e8921c4c3812166a70b47e8))
* stop the exclusion filter from hanging on symlinks that lead outside ([#34](https://github.com/spiral/code-style/issues/34)) ([fd26873](https://github.com/spiral/code-style/commit/fd2687317079e0ee5d2cc452c96477deeecceea1))


### Documentation

* refresh README layout and badges ([#35](https://github.com/spiral/code-style/issues/35)) ([ecaa2f9](https://github.com/spiral/code-style/commit/ecaa2f9fd2cfb1237f4ac4a9205f01a2c026805a))

## [2.4.0](https://github.com/spiral/code-style/compare/v2.3.1...v2.4.0) (2026-10-09)


### Features

* migrate tests to Testo, require PHP 8.2 ([#18](https://github.com/spiral/code-style/issues/18)) ([b720e04](https://github.com/spiral/code-style/commit/b720e044acbe6b3e6b10b6f0f6dd1faa3e18427a))
* sort imports alphabetically and shorten names resolvable by imports ([#14](https://github.com/spiral/code-style/issues/14)) ([75aacad](https://github.com/spiral/code-style/commit/75aacad6002fec4fe04b0ad4590aac08fb568a71))


### Bug Fixes

* report the missing path in `Builder::include()` error ([#19](https://github.com/spiral/code-style/issues/19)) ([4ff4ce6](https://github.com/spiral/code-style/commit/4ff4ce6c94dc3b2784055b3f9fea1a062e785e6f))


### Code Refactoring

* fix psalm 6 issues ([#22](https://github.com/spiral/code-style/issues/22)) ([ccf64ae](https://github.com/spiral/code-style/commit/ccf64ae4a16ec9662c37541983b19fd973319314))
