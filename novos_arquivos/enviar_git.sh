#!/bin/bash
sudo git remote remove origin 2>/dev/null
sudo git remote add origin https://github.com
sudo git push -u origin main
