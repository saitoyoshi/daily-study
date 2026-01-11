#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  char s[1024];
  scanf("%s", s);
  int i = 0;
  while (s[i]) {
	if ('A' <= s[i] && s[i] <= 'Z') {
		putchar(s[i]);
	}
	i++;
  }
  puts("");
  return 0;
}
