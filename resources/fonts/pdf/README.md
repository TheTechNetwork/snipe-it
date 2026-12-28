# Fonts for PDF labels and acceptance forms

TCPDF 7 no longer ships fonts: it expects every install to generate them with `make`, `curl` and a download.
These are the ones Snipe-IT uses, generated once with
`make -C vendor/tecnickcom/tc-lib-pdf-font deps fonts`, so that `composer install` is all an install needs.
`AppServiceProvider` points TCPDF here through `K_PATH_FONTS`.

To add a font, run that command and copy the family's files from
`vendor/tecnickcom/tc-lib-pdf-font/target/fonts/` into the folder of the same name.
Each folder holds its fonts' license.
