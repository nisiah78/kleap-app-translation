# Kleap BACKEND


## Installation

### WINDOWS:
1. WSL2 https://learn.microsoft.com/en-us/windows/wsl/install
2. Ubuntu from the Windows store
3. mkcert both in Windows AND on Ubuntu https://github.com/FiloSottile/mkcert
4. Docker Desktop for Windows https://docs.docker.com/desktop/
5. Edit `~/.profile` and add theses 2 lines (replace the placeholder with your Window's username)

```
export CAROOT="/mnt/c/Users/Stéphane Lou/AppData/Local/mkcert"
alias kleap="./kleap-cli"
```
6. update with `source ~/.profile`
7. create a folder for the frontend and backend code in your home folder, for example `~/dev`

```
mkdir -p ~/dev
cd ~/dev
git clone git@github.com:Lionscreative/kleap-next.git
git clone git@github.com:Lionscreative/kleap-backend.git
```

8. Add a reference to the 2 domains in you Window's HOST file in `c:\windows\system32\etc\drivers\hosts`
```
127.0.0.1 kleap-backend.local
127.0.0.1 kleap.local
```

9. generate a SSH key for your account on Ubuntu and add it to your github account (replace with your github mail and don't set a passphrase)
```
ssh-keygen -t ed25519 -C "your_email@example.com"
eval "$(ssh-agent -s)"
```

10. make kleap-cli executable in each project folder (kleap-next and kleap-backend)
```
cd ..
cd ~/dev/kleap-backend
chmod +x kleap-cli
```

# Start the backend

* go to the project folder (or from the terminal in your IDE)
* `kleap docker up` or `kleap d u`
* the first time it will build the images and then start php, the proxy and mariaDB

## Backend API Testing
- Run tests : `kleap tests` or `kleap phpunit`
- Run tests With xdebug activated : `kleap tests -d` or `kleap phpunit -d`
- To create Test : `kleap symfony make:test`
- To create Factory:  `kleap symfony make:factory --test 'App\\Entity\\Kleap\\MyEntity'`

## Code quality
- Lik the precommit.sh with git hook : `ln -sf $(pwd)/pre-commit.sh $(pwd)/.git/hooks/pre-commit`
- You will probably this so that git pre-commit hooks works: `git config --local core.hooksPath .git/hooks`
