{
  "permissions": {
    "allow": [
      "Bash(sg docker:*)",
      "Bash(chmod 666 /var/run/docker.sock)",
      "Bash(docker exec:*)",
      "Bash(sudo -S usermod -aG docker $USER)",
      "Bash(sudo -S chmod 666 /var/run/docker.sock)",
      "Bash(curl:*)"
    ]
  }
}
