#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,l,r;
  scanf("%d %d %d",&n,&l,&r);
  char s[110];
  scanf("%s",s);
  for (int i = l -1; i < r;i++) {
	if (s[i] != 'o') {
		puts("No");return 0;
	}
  }
  puts("Yes");
  return 0;
}
